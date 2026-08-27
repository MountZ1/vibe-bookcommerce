<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageColinBooks extends Migration
{
  public function up()
  {
    $this->forge->addColumn('books', [
      'image' => [
        'type' => 'VARCHAR',
        'constraint' => '255',
        'null' => true
      ]
    ]);
  }

  public function down()
  {
    //
  }
}
