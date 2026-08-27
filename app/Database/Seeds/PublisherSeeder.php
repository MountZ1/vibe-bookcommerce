<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PublisherSeeder extends Seeder
{
  public function run()
  {
    $publishers = [
      'Gramedia Pustaka Utama',
      'Mizan',
      'Bentang Pustaka',
      'Gagas Media',
      'Republika Penerbit',
      'Erlangga',
      'Kompas',
      'Grasindo',
      'Elex Media Komputindo',
      'Bhuana Ilmu Populer',
      'Kanisius',
      'Andi Publisher',
      'Noura Books',
      'Qanita',
      'Falcon Publishing',
    ];

    $data = [];
    $now  = date('Y-m-d H:i:s');

    foreach ($publishers as $name) {
      $data[] = [
        'name'       => $name,
        'created_at' => $now,
      ];
    }

    $this->db->table('publishers')->insertBatch($data);
  }
}
