<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterProfileLocationColumns extends Migration
{
  public function up()
  {
    // Hapus kolom city lama
    $this->forge->dropColumn('profiles', 'city');

    // Tambah kolom lokasi baru (relasi ke tabel wilayah)
    $this->forge->addColumn('profiles', [
      'province_id' => [
        'type'       => 'INT',
        'constraint' => 11,
        'unsigned'   => true,
        'null'       => true,
        'after'      => 'address',
      ],
      'city_id' => [
        'type'       => 'INT',
        'constraint' => 11,
        'unsigned'   => true,
        'null'       => true,
        'after'      => 'province_id',
      ],
      'district_id' => [
        'type'       => 'INT',
        'constraint' => 11,
        'unsigned'   => true,
        'null'       => true,
        'after'      => 'city_id',
      ],
    ]);
  }

  public function down()
  {
    $this->forge->dropColumn('profile', ['province_id', 'city_id', 'district_id']);

    $this->forge->addColumn('profile', [
      'city' => [
        'type'       => 'VARCHAR',
        'constraint' => '100',
        'null'       => true,
        'after'      => 'address',
      ],
    ]);
  }
}
