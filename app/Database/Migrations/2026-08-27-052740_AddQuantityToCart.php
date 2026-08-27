<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQuantityToCarts extends Migration
{
  public function up()
  {
    $this->forge->addColumn('carts', [
      'quantity' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
        'default'    => 1,
      ],
    ]);
  }

  public function down()
  {
    $this->forge->dropColumn('carts', 'quantity');
  }
}
