<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
   public function up()
{
    $this->forge->addField([

        'id' => [
            'type' => 'INTEGER',
            'auto_increment' => true,
        ],

        'employee_id' => [
            'type' => 'VARCHAR',
            'constraint' => 20,
        ],

        'first_name' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
        ],

        'last_name' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
        ],

        'email' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
        ],

        'role' => [
            'type' => 'VARCHAR',
            'constraint' => 50,
        ],

        'department_id' => [
            'type' => 'INTEGER',
            'null' => true,
        ],

        'status' => [
            'type' => 'VARCHAR',
            'constraint' => 20,
            'default' => 'Active',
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

    $this->forge->createTable('users');
}

   public function down()
{
    $this->forge->dropTable('users');
}
}
