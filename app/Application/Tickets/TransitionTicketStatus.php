<?php

namespace App\Application\Tickets;

use App\Models\Ticket;
use App\Models\TicketActivityLog;
use App\Models\TicketStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransitionTicketStatus
{
    private const ALLOWED_TRANSITIONS = [
        'new' => ['open'],
        'open' => ['pending', 'resolved'],
        'pending' => ['open', 'resolved'],
        'resolved' => ['open', 'closed'],
        'closed' => [],
    ];

    public function handle(int $ticketId, string $targetKey, ?int $actorId): Ticket
    {
        return DB::transaction(function () use ($ticketId, $targetKey, $actorId): Ticket {
            $ticket = Ticket::query()->lockForUpdate()->findOrFail($ticketId);
            $current = TicketStatus::query()->findOrFail($ticket->status_id);
            $target = TicketStatus::query()->where('key', $targetKey)->firstOrFail();

            if (! in_array($targetKey, self::ALLOWED_TRANSITIONS[$current->key] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => "Transition from {$current->key} to {$targetKey} is not allowed.",
                ]);
            }

            $ticket->status()->associate($target);

            if ($targetKey === 'resolved') {
                $ticket->resolved_at = now();
            } elseif ($current->key === 'resolved' && $targetKey === 'open') {
                $ticket->resolved_at = null;
            }

            if ($targetKey === 'closed') {
                $ticket->closed_at = now();
            }

            $ticket->save();

            TicketActivityLog::query()->create([
                'ticket_id' => $ticket->id,
                'actor_id' => $actorId,
                'event' => 'ticket.status_changed',
                'old_values' => ['status' => $current->key],
                'new_values' => ['status' => $target->key],
            ]);

            return $ticket->load('status');
        }, attempts: 3);
    }
}
