<?php

namespace Database\Seeders;

use App\Models\TicketPriority;
use App\Models\TicketStatus;
use Illuminate\Database\Seeder;

class TicketReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['key' => 'new', 'label' => 'New', 'is_terminal' => false, 'sort_order' => 10],
            ['key' => 'open', 'label' => 'Open', 'is_terminal' => false, 'sort_order' => 20],
            ['key' => 'pending', 'label' => 'Pending', 'is_terminal' => false, 'sort_order' => 30],
            ['key' => 'resolved', 'label' => 'Resolved', 'is_terminal' => true, 'sort_order' => 40],
            ['key' => 'closed', 'label' => 'Closed', 'is_terminal' => true, 'sort_order' => 50],
        ] as $status) {
            TicketStatus::query()->updateOrCreate(['key' => $status['key']], $status);
        }

        foreach ([
            ['key' => 'low', 'label' => 'Low', 'level' => 10],
            ['key' => 'normal', 'label' => 'Normal', 'level' => 20],
            ['key' => 'high', 'label' => 'High', 'level' => 30],
            ['key' => 'critical', 'label' => 'Critical', 'level' => 40],
        ] as $priority) {
            TicketPriority::query()->updateOrCreate(['key' => $priority['key']], $priority);
        }
    }
}
