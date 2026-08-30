<?php

namespace App\Models;

use CodeIgniter\Model;

class Profile extends Model
{
  protected $table            = 'profiles';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;
  protected $returnType       = 'array';
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields = [
    'user_id',
    'full_name',
    'phone',
    'address',
    'province_id',
    'city_id',
    'district_id',
    'postal_code',
    'avatar',
  ];

  protected bool $allowEmptyInserts = false;
  protected bool $updateOnlyChanged = true;

  protected array $casts = [];
  protected array $castHandlers = [];

  // Dates
  protected $useTimestamps = false;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $deletedField  = 'deleted_at';

  // Validation
  protected $validationRules = [
    'user_id'     => 'required|is_natural_no_zero',
    'full_name'   => 'required|min_length[3]|max_length[150]',
    'phone'       => 'required|min_length[9]|max_length[20]|regex_match[/^[0-9+\-\s]+$/]',
    'address'     => 'required|min_length[10]',
    'province_id' => 'required|is_natural_no_zero',
    'city_id'     => 'required|is_natural_no_zero',
    'district_id' => 'required|is_natural_no_zero',
    'postal_code' => 'required|exact_length[5]|numeric',
    'avatar'      => 'permit_empty|max_length[255]',
  ];

  protected $validationMessages = [
    'full_name' => [
      'required'   => 'Nama lengkap wajib diisi.',
      'min_length' => 'Nama lengkap minimal 3 karakter.',
    ],
    'phone' => [
      'required'    => 'Nomor telepon wajib diisi.',
      'min_length'  => 'Nomor telepon minimal 9 digit.',
      'regex_match' => 'Format nomor telepon tidak valid.',
    ],
    'address' => [
      'required'   => 'Alamat wajib diisi.',
      'min_length' => 'Alamat terlalu singkat, mohon lengkapi.',
    ],
    'province_id' => ['required' => 'Provinsi wajib dipilih.'],
    'city_id'     => ['required' => 'Kota/Kabupaten wajib dipilih.'],
    'district_id' => ['required' => 'Kecamatan wajib dipilih.'],
    'postal_code' => [
      'required'     => 'Kode pos wajib diisi.',
      'exact_length' => 'Kode pos harus 5 digit.',
      'numeric'      => 'Kode pos hanya boleh angka.',
    ],
  ];
  protected $skipValidation       = false;
  protected $cleanValidationRules = true;

  // Callbacks
  protected $allowCallbacks = true;
  protected $beforeInsert   = [];
  protected $afterInsert    = [];
  protected $beforeUpdate   = [];
  protected $afterUpdate    = [];
  protected $beforeFind     = [];
  protected $afterFind      = [];
  protected $beforeDelete   = [];
  protected $afterDelete    = [];
}
