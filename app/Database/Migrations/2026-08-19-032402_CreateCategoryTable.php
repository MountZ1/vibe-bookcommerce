<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCategoryTable extends Migration
{
  public function up()
  {
    $this->forge->addField([
      'id' => [
        'type' => 'INT',
        'constraint' => 5,
        'unsigned' => true,
        'auto_increment' => true
      ],
      'name' => [
        'type' => 'VARCHAR',
        'constraint' => 255
      ],
      'slug' => [
        'type' => 'VARCHAR',
        'constraint' => 255
      ],
      'created_at' => [
        'type' => 'DATETIME',
        'null' => true,
        'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
      ],
    ]);

    $this->forge->addPrimaryKey('id');
    $this->forge->addKey('name');   //index category name
    $this->forge->createTable("categories");
  }

  public function down()
  {
    $this->forge->dropTable('categories');
  }
}
