<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCommentsTable extends Migration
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

        'user_id' => [
            'type' => 'INTEGER',
        ],

        'comment' => [
            'type' => 'TEXT',
        ],

        'is_internal' => [
            'type' => 'INTEGER',
            'constraint' => 1,
            'default' => 0,
        ],

        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],

        'updated_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],

    ]);

    $this->forge->addKey('id', true);

    $this->forge->addKey('ticket_id');

    $this->forge->addKey('user_id');

    $this->forge->createTable('comments');
}

public function down()
{
    $this->forge->dropTable('comments');
}
}
