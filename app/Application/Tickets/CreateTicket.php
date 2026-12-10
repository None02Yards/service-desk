<?php

namespace App\Application\Tickets;

use App\Models\Ticket;
use App\Models\TicketActivityLog;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class CreateTicket
{
    /**
     * Create a ticket and its first audit event atomically.
     *
     * @param array{requester_id:int, subject:string, description:string, priority:string, type:string, source?:string, team_id?:int|null, category_id?:int|null} $data
     */
    public function handle(array $data): Ticket
    {
        if (! in_array($data['type'], ['incident', 'service_request'], true)) {
            throw new InvalidArgumentException('Unsupported ticket type.');
        }

        return DB::transaction(function () use ($data): Ticket {
            $status = TicketStatus::query()->where('key', 'new')->firstOrFail();
            $priority = TicketPriority::query()->where('key', $data['priority'])->firstOrFail();
            $publicId = (string) Str::ulid();

            $ticket = Ticket::query()->create([
                'public_id' => $publicId,
                'ticket_number' => 'SD-'.now()->format('Y').'-'.substr($publicId, -10),
                'requester_id' => $data['requester_id'],
                'team_id' => $data['team_id'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'status_id' => $status->id,
                'priority_id' => $priority->id,
                'type' => $data['type'],
                'source' => $data['source'] ?? 'portal',
                'subject' => $data['subject'],
                'description' => $data['description'],
            ]);

            TicketActivityLog::query()->create([
                'ticket_id' => $ticket->id,
                'actor_id' => $data['requester_id'],
                'event' => 'ticket.created',
                'new_values' => [
                    'status' => $status->key,
                    'priority' => $priority->key,
                    'type' => $ticket->type,
                ],
            ]);

            return $ticket->load(['status', 'priority', 'requester']);
        }, attempts: 3);
    }
}
