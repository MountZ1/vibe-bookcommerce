<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class FileController extends BaseController
{
  /**
   * Folder yang diizinkan untuk diakses lewat route ini.
   * Tambahkan folder baru di sini setiap kali ada modul baru yang butuh serve gambar.
   * Key = nama folder di URL, Value = path fisik relatif dari WRITEPATH/uploads/
   */
  protected array $allowedFolders = [
    'books'      => 'books',
    'categories' => 'categories',
    'authors'    => 'authors',
    'publishers' => 'publishers',
    'users'      => 'users',
  ];

  public function show(string $folder, string $filename)
  {
    if (!array_key_exists($folder, $this->allowedFolders)) {
      throw PageNotFoundException::forPageNotFound('Folder tidak dikenali.');
    }

    $baseDir = WRITEPATH . 'uploads/' . $this->allowedFolders[$folder];
    $path    = $baseDir . '/' . $filename;

    $realPath   = realpath($path);
    $allowedDir = realpath($baseDir);

    // Cegah path traversal (../../etc/passwd, dsb) dan pastikan file
    // benar-benar berada di dalam folder yang diizinkan.
    if ($realPath === false || $allowedDir === false || strpos($realPath, $allowedDir) !== 0) {
      throw PageNotFoundException::forPageNotFound('File tidak ditemukan.');
    }

    if (!is_file($realPath)) {
      throw PageNotFoundException::forPageNotFound('File tidak ditemukan.');
    }

    return $this->response->download($realPath, null, false);
    // false = inline (tampil di browser), bukan force download
  }
}
