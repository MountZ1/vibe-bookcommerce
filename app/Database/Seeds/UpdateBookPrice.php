<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UpdateBookPrice extends Seeder
{
  public function run()
  {
    $books = $this->db->table('books')->select('id')->get()->getResultArray();

    foreach ($books as $book) {
      $randomPrice = random_int(45, 275) * 1000; // hasil: kelipatan 1000, antara 45000-275000

      $this->db->table('books')
        ->where('id', $book['id'])
        ->update(['price' => $randomPrice]);
    }

    echo count($books) . ' books berhasil di-update dengan harga random.' . PHP_EOL;
  }
}
