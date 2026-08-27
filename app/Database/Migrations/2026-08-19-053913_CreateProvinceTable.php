<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProvinceTable extends Migration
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
      'external_id' => [
        'type'       => 'VARCHAR',
        'constraint' => '20',
        'comment'    => 'ID dari provider API (RajaOngkir/Komerce)',
      ],
      'name' => [
        'type'       => 'VARCHAR',
        'constraint' => '100',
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
    $this->forge->addUniqueKey('external_id');
    $this->forge->addKey('name');
    $this->forge->createTable('provinces');
  }

  public function down()
  {
    $this->forge->dropTable('provinces');
  }
}
