<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSubdistrictTable extends Migration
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
      'district_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
        'comment'    => 'FK ke districts.id (bukan external_id)',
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
      'zip_code' => [
        'type'       => 'VARCHAR',
        'constraint' => '10',
        'null'       => true,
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
    $this->forge->addKey('district_id');
    $this->forge->addKey('name');

    $this->forge->addForeignKey('district_id', 'districts', 'id', 'CASCADE', 'CASCADE');

    $this->forge->createTable('subdistricts');
  }

  public function down()
  {
    $this->forge->dropForeignKey('subdistricts', 'subdistricts_district_id_foreign');
    $this->forge->dropTable('subdistricts');
  }
}
