<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePurchaseDetailTable extends Migration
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
      'purchase_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
      ],
      'book_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
      ],
      'quantity' => [
        'type'       => 'INT',
        'constraint' => 5,
        'default'    => 1,
      ],
      'price' => [
        'type'       => 'DECIMAL',
        'constraint' => '12,2',
      ],
      'subtotal' => [
        'type'       => 'DECIMAL',
        'constraint' => '12,2',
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
    $this->forge->addKey('purchase_id');
    $this->forge->addKey('book_id');

    $this->forge->addForeignKey('purchase_id', 'purchases', 'id', 'CASCADE', 'CASCADE');
    $this->forge->addForeignKey('book_id', 'books', 'id', 'CASCADE', 'RESTRICT');

    $this->forge->createTable('purchase_details');
  }

  public function down()
  {
    $this->forge->dropForeignKey('purchase_details', 'purchase_details_purchase_id_foreign');
    $this->forge->dropForeignKey('purchase_details', 'purchase_details_book_id_foreign');
    $this->forge->dropTable('purchase_details');
  }
}
