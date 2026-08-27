<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
  public function run()
  {
    $categories = [
      'Fiksi',
      'Non-Fiksi',
      'Sains',
      'Teknologi',
      'Sejarah',
      'Biografi',
      'Agama & Spiritual',
      'Bisnis & Ekonomi',
      'Psikologi',
      'Pendidikan',
      'Kesehatan',
      'Seni & Desain',
      'Novel Romantis',
      'Misteri & Thriller',
      'Fantasi',
      'Fiksi Ilmiah',
      'Puisi',
      'Anak-anak',
      'Remaja',
      'Komik & Manga',
    ];

    $data = [];
    $now = date('Y-m-d H:i:s');

    foreach ($categories as $name) {
      $data[] = [
        'name'       => $name,
        'created_at' => $now,
      ];
    }

    // Sesuaikan kalau tabel categories kamu tidak punya created_at/updated_at
    $this->db->table('categories')->insertBatch($data);
  }
}
