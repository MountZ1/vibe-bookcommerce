<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPricetoBooks extends Migration
{
  public function up()
  {
    $this->forge->addColumn('books', [
      'price' => [
        'type'       => 'DECIMAL',
        'constraint' => '10,2',
        'unsigned'   => true,
        'default'    => 0,
        'after'      => 'title', // opsional: taruh kolom setelah kolom tertentu
      ],
    ]);
  }

  public function down()
  {
    $this->forge->dropColumn('books', 'price');
  }
}
