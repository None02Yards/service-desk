<?php

namespace Tests\Feature;

use App\Application\Tickets\CreateTicket;
use App\Application\Tickets\TransitionTicketStatus;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\User;
use Database\Seeders\TicketReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_creation_writes_ticket_and_audit_event(): void
    {
        $this->seed(TicketReferenceDataSeeder::class);
        $requester = User::query()->create([
            'name' => 'Requester',
            'email' => 'requester@example.test',
            'password' => 'password',
        ]);

        $ticket = app(CreateTicket::class)->handle([
            'requester_id' => $requester->id,
            'subject' => 'Cannot access email',
            'description' => 'Outlook login fails after password reset.',
            'priority' => 'high',
            'type' => 'incident',
        ]);

        $this->assertSame('new', $ticket->status->key);
        $this->assertSame('high', $ticket->priority->key);
        $this->assertDatabaseHas('ticket_activity_logs', [
            'ticket_id' => $ticket->id,
            'event' => 'ticket.created',
        ]);
    }

    public function test_ticket_status_transition_is_recorded_atomically(): void
    {
        $this->seed(TicketReferenceDataSeeder::class);
        $requester = User::query()->create([
            'name' => 'Requester',
            'email' => 'requester2@example.test',
            'password' => 'password',
        ]);

        $ticket = app(CreateTicket::class)->handle([
            'requester_id' => $requester->id,
            'subject' => 'VPN unavailable',
            'description' => 'Cannot connect to corporate VPN.',
            'priority' => 'normal',
            'type' => 'incident',
        ]);

        $updated = app(TransitionTicketStatus::class)->handle($ticket->id, 'open', $requester->id);

        $this->assertSame('open', $updated->status->key);
        $this->assertDatabaseHas('ticket_activity_logs', [
            'ticket_id' => $ticket->id,
            'event' => 'ticket.status_changed',
        ]);
    }
}
