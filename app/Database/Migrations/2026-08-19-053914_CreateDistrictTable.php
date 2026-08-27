<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDistrictTable extends Migration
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
      'city_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
        'comment'    => 'FK ke cities.id (bukan external_id)',
      ],
      'external_id' => [
        'type'       => 'VARCHAR',
        'constraint' => '20',
        'comment'    => 'ID dari provider API, dipakai buat District Calculate Cost',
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
    $this->forge->addKey('city_id');
    $this->forge->addKey('name');

    $this->forge->addForeignKey('city_id', 'cities', 'id', 'CASCADE', 'CASCADE');

    $this->forge->createTable('districts');
  }

  public function down()
  {
    $this->forge->dropForeignKey('districts', 'districts_city_id_foreign');
    $this->forge->dropTable('districts');
  }
}
