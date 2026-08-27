<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  public function run()
  {
    $this->call(CategorySeeder::class);
    $this->call(AuthorSeeder::class);
    $this->call(PublisherSeeder::class);
    $this->call(BookSeeder::class);
  }
}
