<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePurchaseTable extends Migration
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
      'user_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
      ],
      'expedition_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
        'null'       => true,
      ],
      'invoice_number' => [
        'type'       => 'VARCHAR',
        'constraint' => '50',
      ],
      'subtotal' => [
        'type'       => 'DECIMAL',
        'constraint' => '12,2',
        'default'    => 0,
      ],
      'shipping_cost' => [
        'type'       => 'DECIMAL',
        'constraint' => '10,2',
        'default'    => 0,
      ],
      'total_price' => [
        'type'       => 'DECIMAL',
        'constraint' => '12,2',
        'default'    => 0,
      ],
      'status' => [
        'type'       => 'ENUM',
        'constraint' => ['pending', 'paid', 'shipped', 'completed', 'cancelled'],
        'default'    => 'pending',
      ],
      'purchased_at' => [
        'type' => 'DATETIME',
        'null' => true,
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
    $this->forge->addUniqueKey('invoice_number');
    $this->forge->addKey('user_id');
    $this->forge->addKey('status');

    $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
    $this->forge->addForeignKey('expedition_id', 'expeditions', 'id', 'SET NULL', 'CASCADE');

    $this->forge->createTable('purchases');
  }

  public function down()
  {
    $this->forge->dropForeignKey('purchases', 'purchases_user_id_foreign');
    $this->forge->dropForeignKey('purchases', 'purchases_expedition_id_foreign');
    $this->forge->dropTable('purchases');
  }
}
