<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class BookSeeder extends Seeder
{
  protected string $uploadPath = WRITEPATH . 'uploads/books';

  public function run()
  {
    helper('slugger');

    $faker  = Factory::create('id_ID');

    $categoryIds  = array_column($this->db->table('categories')->select('id')->get()->getResultArray(), 'id');
    $authorIds    = array_column($this->db->table('authors')->select('id')->get()->getResultArray(), 'id');
    $publisherIds = array_column($this->db->table('publishers')->select('id')->get()->getResultArray(), 'id');

    if (empty($categoryIds) || empty($authorIds) || empty($publisherIds)) {
      echo "Category, Author, atau Publisher masih kosong. Jalankan seeder itu terlebih dahulu.\n";
      return;
    }

    if (!is_dir($this->uploadPath)) {
      mkdir($this->uploadPath, 0755, true);
    }

    $languages = ['Indonesia', 'Inggris', 'Jepang', 'Jerman', 'Prancis'];
    $usedIsbns = [];
    $now       = date('Y-m-d H:i:s');
    $total     = 100;

    for ($i = 0; $i < $total; $i++) {
      $title = ucwords($faker->words(random_int(2, 5), true));

      do {
        $isbn = '978' . $faker->numerify('##########');
      } while (in_array($isbn, $usedIsbns, true));
      $usedIsbns[] = $isbn;

      $imageName = $this->downloadCoverImage($i);

      $data = [
        'title'            => $title,
        'slug'             => slugger($title) . '-' . $i,
        'isbn'             => $isbn,
        'image'            => $imageName,
        'category_id'      => $categoryIds[array_rand($categoryIds)],
        'author_id'        => $authorIds[array_rand($authorIds)],
        'publisher_id'     => $publisherIds[array_rand($publisherIds)],
        'stock'            => random_int(0, 100),
        'weight'           => random_int(150, 800),
        'width'            => random_int(12, 21),
        'length'           => random_int(18, 29),
        'language'         => $languages[array_rand($languages)],
        'pages'            => random_int(80, 600),
        'publication_date' => $faker->dateTimeBetween('-15 years', 'now')->format('Y-m-d'),
        'created_at'       => $now,
      ];

      $this->db->table('books')->insert($data);

      echo "[" . ($i + 1) . "/{$total}] {$title} — gambar: {$imageName}\n";
    }

    echo "Selesai. {$total} data buku berhasil di-seed.\n";
  }

  /**
   * Download 1 gambar cover acak dan simpan ke writable/uploads/books.
   * Fallback ke 'placeholder.jpg' kalau download gagal (misal tidak ada koneksi internet).
   */
  protected function downloadCoverImage(int $seed): string
  {
    $filename = bin2hex(random_bytes(16)) . '.jpg';
    $filePath = $this->uploadPath . '/' . $filename;

    $url = "https://picsum.photos/seed/book{$seed}/400/600";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // picsum redirect ke URL gambar asli
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // hindari isu SSL cert di lokal/Windows

    $imageData = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error     = curl_error($ch);
    curl_close($ch);

    if ($imageData !== false && $httpCode === 200 && !empty($imageData)) {
      file_put_contents($filePath, $imageData);

      if (is_file($filePath) && filesize($filePath) > 0) {
        return $filename;
      }
    }

    // Gagal download (timeout, tidak ada internet, dll) -> fallback
    return 'placeholder.jpg';
  }
}
