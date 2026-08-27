<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateExpeditionTable extends Migration
{
  public function up()
  {
    $this->forge->addField([
      'id' => [
        'type'           => 'INT',
        'constraint'     => 5,
        'unsigned'       => true,
        'auto_increment' => true,
      ],
      'name' => [
        'type'       => 'VARCHAR',
        'constraint' => '100',
      ],
      'code' => [
        'type'       => 'VARCHAR',
        'constraint' => '20',
        'null'       => true,
      ],
      'is_active' => [
        'type'    => 'TINYINT',
        'constraint' => 1,
        'default' => 1,
      ],
      'created_at' => [
        'type'    => 'DATETIME',
        'null'    => true,
        'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
      ],
      'updated_at' => [
        'type' => 'DATETIME',
        'null' => true,
      ],
    ]);

    $this->forge->addPrimaryKey('id');
    $this->forge->addUniqueKey('code');
    $this->forge->createTable('expeditions');
  }

  public function down()
  {
    $this->forge->dropTable('expeditions');
  }
}
