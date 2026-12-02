<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTrailsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 150],
            'location'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'      => ['type' => 'TEXT'],
            'difficulty'       => ['type' => 'ENUM', 'constraint' => ['easy', 'moderate', 'hard'], 'default' => 'easy'],
            'length_km'        => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'duration_minutes' => ['type' => 'INT', 'unsigned' => true],
            'latitude'         => ['type' => 'DECIMAL', 'constraint' => '10,7'],
            'longitude'        => ['type' => 'DECIMAL', 'constraint' => '10,7'],
            'image'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('trails');
    }

    public function down()
    {
        $this->forge->dropTable('trails');
    }
}