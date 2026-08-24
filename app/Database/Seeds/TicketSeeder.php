<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run()
    {
        $data = [

            [
                'ticket_no' => 'INC-1001',
                'title' => 'Database Server Offline',
                'description' => 'Primary database is not responding.',
                'priority' => 'Critical',
                'status' => 'Open',
                'assigned_to' => 'Infrastructure Team'
            ],

            [
                'ticket_no' => 'INC-1002',
                'title' => 'API Gateway Timeout',
                'description' => 'Gateway returning 504 errors.',
                'priority' => 'High',
                'status' => 'Assigned',
                'assigned_to' => 'Backend Team'
            ],

            [
                'ticket_no' => 'INC-1003',
                'title' => 'Login Authentication Failure',
                'description' => 'Users cannot sign in.',
                'priority' => 'High',
                'status' => 'Open',
                'assigned_to' => null
            ],

            [
                'ticket_no' => 'INC-1004',
                'title' => 'SSL Certificate Expired',
                'description' => 'Customer portal certificate expired.',
                'priority' => 'Medium',
                'status' => 'In Progress',
                'assigned_to' => 'Security Team'
            ],

            [
                'ticket_no' => 'INC-1005',
                'title' => 'SQL Injection Attempt Detected',
                'description' => 'Firewall detected malicious requests.',
                'priority' => 'Critical',
                'status' => 'Open',
                'assigned_to' => 'Security Team'
            ]

        ];

        $this->db->table('tickets')->insertBatch($data);
    }
}