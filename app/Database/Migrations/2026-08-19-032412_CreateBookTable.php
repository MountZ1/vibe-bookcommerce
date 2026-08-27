<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookTable extends Migration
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
      'title' => [
        'type'       => 'VARCHAR',
        'constraint' => '255',
      ],
      'slug' => [
        'type'       => 'VARCHAR',
        'constraint' => '255',
      ],
      'weight' => [
        'type' => 'INT',
      ],
      'category_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
      ],
      'author_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
      ],
      'publisher_id' => [
        'type'       => 'INT',
        'constraint' => 5,
        'unsigned'   => true,
      ],
      'isbn' => [
        'type'       => 'VARCHAR',
        'constraint' => '20',
      ],
      'width' => [
        'type' => 'INT',
        'null' => true,
      ],
      'length' => [
        'type' => 'INT',
        'null' => true,
      ],
      'language' => [
        'type'       => 'VARCHAR',
        'constraint' => '50',
        'null'       => true,
      ],
      'pages' => [
        'type' => 'INT',
        'null' => true,
      ],
      'publication_date' => [
        'type' => 'DATE',
        'null' => true,
      ],
      'created_at' => [
        'type'    => 'DATETIME',
        'null'    => true,
        'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
      ],
    ]);

    $this->forge->addPrimaryKey('id');
    $this->forge->addKey('title');
    $this->forge->addKey('category_id');
    $this->forge->addKey('author_id');
    $this->forge->addKey('publisher_id');
    $this->forge->addUniqueKey('slug');
    $this->forge->addUniqueKey('isbn');
    $this->forge->createTable('books');
  }

  public function down()
  {
    $this->forge->dropTable('books');
  }
}
