<?php

namespace App\Models;

use CodeIgniter\Model;

class Book extends Model
{
  protected $table            = 'books';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;
  protected $returnType       = 'array';
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields    = [
    'stock',
    'title',
    'slug',
    'weight',
    'category_id',
    'author_id',
    'publisher_id',
    'isbn',
    'width',
    'length',
    'language',
    'pages',
    'publication_date',
    'image',
    'price',
  ];

  protected bool $allowEmptyInserts = false;
  protected bool $updateOnlyChanged = true;

  protected array $casts = [
    'stock'        => 'integer',
    'weight'       => 'integer',
    'width'        => 'integer',
    'length'       => 'integer',
    'pages'        => 'integer',
    'category_id'  => 'integer',
    'author_id'    => 'integer',
    'publisher_id' => 'integer',
    'price'        => 'float',
  ];
  protected array $castHandlers = [];

  // Dates
  protected $useTimestamps = false;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $deletedField  = 'deleted_at';

  // Validation
  protected $validationRules = [
    'title'            => 'required|string|min_length[3]|max_length[255]',
    'stock'            => 'permit_empty|integer|greater_than_equal_to[0]',
    'weight'           => 'permit_empty|integer|greater_than_equal_to[1]',
    'category_id'      => 'required|is_natural_no_zero',
    'author_id'        => 'required|is_natural_no_zero',
    'publisher_id'     => 'required|is_natural_no_zero',
    'isbn'             => 'required|string|min_length[10]|max_length[17]|is_unique[books.isbn,id,{id}]',
    'width'            => 'permit_empty|integer|greater_than_equal_to[0]',
    'length'           => 'permit_empty|integer|greater_than_equal_to[0]',
    'language'         => 'permit_empty|string|max_length[50]',
    'pages'            => 'permit_empty|integer|greater_than_equal_to[1]',
    'publication_date' => 'permit_empty|valid_date',
    'image'            => 'permit_empty|string|max_length[255]',
    'price'            => 'required|numeric|greater_than_equal_to[0]',
  ];

  protected $validationMessages = [
    'title' => [
      'required'   => 'Judul buku wajib diisi.',
      'string'     => 'Judul buku harus berupa teks.',
      'min_length' => 'Judul buku minimal {param} karakter.',
      'max_length' => 'Judul buku maksimal {param} karakter.',
    ],
    'stock' => [
      'integer'              => 'Stok harus berupa angka bulat.',
      'greater_than_equal_to' => 'Stok tidak boleh kurang dari {param}.',
    ],
    'weight' => [
      'integer'              => 'Berat harus berupa angka bulat.',
      'greater_than_equal_to' => 'Berat minimal {param} gram.',
    ],
    'category_id' => [
      'required'          => 'Kategori wajib dipilih.',
      'is_natural_no_zero' => 'Kategori yang dipilih tidak valid.',
    ],
    'author_id' => [
      'required'          => 'Penulis wajib dipilih.',
      'is_natural_no_zero' => 'Penulis yang dipilih tidak valid.',
    ],
    'publisher_id' => [
      'required'          => 'Penerbit wajib dipilih.',
      'is_natural_no_zero' => 'Penerbit yang dipilih tidak valid.',
    ],
    'isbn' => [
      'required'   => 'ISBN wajib diisi.',
      'string'     => 'ISBN harus berupa teks.',
      'min_length' => 'ISBN minimal {param} karakter.',
      'max_length' => 'ISBN maksimal {param} karakter.',
      'is_unique'  => 'ISBN ini sudah terdaftar, gunakan ISBN lain.',
    ],
    'width' => [
      'integer'              => 'Lebar harus berupa angka bulat.',
      'greater_than_equal_to' => 'Lebar tidak boleh bernilai negatif.',
    ],
    'length' => [
      'integer'              => 'Panjang harus berupa angka bulat.',
      'greater_than_equal_to' => 'Panjang tidak boleh bernilai negatif.',
    ],
    'language' => [
      'string'     => 'Bahasa harus berupa teks.',
      'max_length' => 'Bahasa maksimal {param} karakter.',
    ],
    'pages' => [
      'integer'              => 'Jumlah halaman harus berupa angka bulat.',
      'greater_than_equal_to' => 'Jumlah halaman minimal {param} halaman.',
    ],
    'publication_date' => [
      'valid_date' => 'Tanggal terbit tidak valid.',
    ],
    'image' => [
      'string'     => 'Gambar tidak valid.',
      'max_length' => 'Nama file gambar terlalu panjang.',
    ],
    'price' => [
      'required'              => 'Harga buku wajib diisi.',
      'numeric'               => 'Harga harus berupa angka.',
      'greater_than_equal_to' => 'Harga tidak boleh bernilai negatif.',
    ],
  ];

  protected $skipValidation       = false;
  protected $cleanValidationRules = true;

  // Callbacks
  protected $allowCallbacks = true;
  protected $beforeInsert   = ['generateSlug'];
  protected $afterInsert    = [];
  protected $beforeUpdate   = ['generateSlug'];
  protected $afterUpdate    = [];
  protected $beforeFind     = [];
  protected $afterFind      = [];
  protected $beforeDelete   = [];
  protected $afterDelete    = [];

  protected function generateSlug(array $data)
  {
    helper('slugger');

    if (isset($data['data']['title'])) {
      $data['data']['slug'] = slugger($data['data']['title']);
    }

    return $data;
  }
}
