<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Carts extends Migration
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
      'book_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
      ],
      'created_at' => [
        'type'    => 'DATETIME',
        'null'    => true,
        'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
      ],
      'updated_at' => [
        'type'    => 'DATETIME',
        'null'    => true,
        'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
      ],
    ]);

    $this->forge->addPrimaryKey('id');
    $this->forge->addKey('user_id');
    $this->forge->addKey('book_id');

    $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
    $this->forge->addForeignKey('book_id', 'books', 'id', 'CASCADE', 'CASCADE');

    $this->forge->createTable('carts');
  }

  public function down()
  {
    $this->forge->dropTable('carts');
  }
}
