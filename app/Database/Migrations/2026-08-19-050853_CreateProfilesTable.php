<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProfileTable extends Migration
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
      'full_name' => [
        'type'       => 'VARCHAR',
        'constraint' => '150',
        'null'       => true,
      ],
      'phone' => [
        'type'       => 'VARCHAR',
        'constraint' => '20',
        'null'       => true,
      ],
      'address' => [
        'type' => 'TEXT',
        'null' => true,
      ],
      'city' => [
        'type'       => 'VARCHAR',
        'constraint' => '100',
        'null'       => true,
      ],
      'postal_code' => [
        'type'       => 'VARCHAR',
        'constraint' => '10',
        'null'       => true,
      ],
      'avatar' => [
        'type'       => 'VARCHAR',
        'constraint' => '255',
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
    $this->forge->addUniqueKey('user_id'); // 1 user cuma punya 1 profile
    $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
    $this->forge->createTable('profiles');
  }

  public function down()
  {
    $this->forge->dropForeignKey('profiles', 'profiles_user_id_foreign');
    $this->forge->dropTable('profiles');
  }
}
