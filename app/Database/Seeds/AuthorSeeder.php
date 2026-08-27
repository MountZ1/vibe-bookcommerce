<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class AuthorSeeder extends Seeder
{
  public function run()
  {
    $faker = Factory::create('id_ID'); // locale Indonesia
    $data  = [];
    $now   = date('Y-m-d H:i:s');

    for ($i = 0; $i < 40; $i++) {
      $data[] = [
        'name'       => $faker->name(),
        'created_at' => $now,
      ];
    }

    $this->db->table('authors')->insertBatch($data);
  }
}
