<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCityTable extends Migration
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
      'province_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
        'comment'    => 'FK ke provinces.id (bukan external_id)',
      ],
      'external_id' => [
        'type'       => 'VARCHAR',
        'constraint' => '20',
        'comment'    => 'ID dari provider API',
      ],
      'name' => [
        'type'       => 'VARCHAR',
        'constraint' => '100',
      ],
      'type' => [
        'type'       => 'VARCHAR',
        'constraint' => '20',
        'null'       => true,
        'comment'    => 'Kota / Kabupaten',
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
    $this->forge->addKey('province_id');
    $this->forge->addKey('name');

    $this->forge->addForeignKey('province_id', 'provinces', 'id', 'CASCADE', 'CASCADE');

    $this->forge->createTable('cities');
  }

  public function down()
  {
    $this->forge->dropForeignKey('cities', 'cities_province_id_foreign');
    $this->forge->dropTable('cities');
  }
}
