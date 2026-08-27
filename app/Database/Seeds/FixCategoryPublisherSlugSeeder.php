<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FixCategoryPublisherSlugSeeder extends Seeder
{
  public function run()
  {
    helper('slugger');

    $this->fixSlugFor('categories');
    $this->fixSlugFor('publishers');
  }

  /**
   * Ambil semua baris di tabel yang slug-nya masih kosong/null,
   * generate slug dari kolom 'name', lalu update balik ke database.
   */
  protected function fixSlugFor(string $table): void
  {
    $rows = $this->db->table($table)
      ->select('id, name')
      ->groupStart()
      ->where('slug', null)
      ->orWhere('slug', '')
      ->groupEnd()
      ->get()
      ->getResultArray();

    if (empty($rows)) {
      echo "Semua data di '{$table}' sudah punya slug. Tidak ada yang perlu diperbaiki.\n";
      return;
    }

    $updated = 0;

    foreach ($rows as $row) {
      $slug = slugger($row['name']);

      // Pastikan slug unik, kalau ada duplikat tambahkan suffix id
      $exists = $this->db->table($table)
        ->where('slug', $slug)
        ->where('id !=', $row['id'])
        ->countAllResults();

      if ($exists > 0) {
        $slug .= '-' . $row['id'];
      }

      $this->db->table($table)
        ->where('id', $row['id'])
        ->update(['slug' => $slug]);

      $updated++;
    }

    echo "{$updated} baris di '{$table}' berhasil diperbarui slug-nya.\n";
  }
}
