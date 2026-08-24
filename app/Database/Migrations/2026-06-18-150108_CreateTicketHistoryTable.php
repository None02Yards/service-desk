<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketHistoryTable extends Migration
{
  public function up()
{
    $this->forge->addField([

        'id' => [
            'type' => 'INTEGER',
            'auto_increment' => true,
        ],

        'ticket_id' => [
            'type' => 'INTEGER',
        ],

        'action' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
        ],

        'old_value' => [
            'type' => 'TEXT',
            'null' => true,
        ],

        'new_value' => [
            'type' => 'TEXT',
            'null' => true,
        ],

        'performed_by' => [
            'type' => 'INTEGER',
            'null' => true,
        ],

        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],

    ]);

    $this->forge->addKey('id', true);

    $this->forge->addKey('ticket_id');

    $this->forge->addKey('performed_by');

    $this->forge->createTable('ticket_history');
}

    public function down()
{
    $this->forge->dropTable('ticket_history');
}
}
