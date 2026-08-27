<?php

namespace App\Models;

use CodeIgniter\Model;

class User extends Model
{
  protected $table            = 'users';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;

  protected $returnType     = 'array';
  protected $useSoftDeletes = true;
  protected $protectFields  = true;

  protected $allowedFields = [
    'name',
    'email',
    'password',
    'role_id',
  ];

  protected bool $allowEmptyInserts = false;
  protected bool $updateOnlyChanged = true;

  protected array $casts        = [];
  protected array $castHandlers = [];

  // Dates
  protected $useTimestamps = false;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $deletedField  = 'deleted_at';

  // Validation
  protected $validationRules = [
    'name'     => 'required|min_length[3]|max_length[150]',
    'email'    => 'required|valid_email|is_unique[users.email,id,{id}]',
    'password' => [
      'required',
      'min_length[8]',
      'regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/]',
    ],
    'role_id'  => 'permit_empty|is_natural_no_zero',
  ];

  protected $validationMessages = [
    'name' => [
      'required'   => 'Nama wajib diisi.',
      'min_length' => 'Nama minimal 3 karakter.',
    ],
    'email' => [
      'required'    => 'Email wajib diisi.',
      'valid_email' => 'Format email tidak valid.',
      'is_unique'   => 'Email "{value}" sudah terdaftar.',
    ],
    'password' => [
      'required'   => 'Password wajib diisi.',
      'min_length' => 'Password minimal 8 karakter.',
      'regex_match' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
    ],
    'role_id' => [
      'is_natural_no_zero' => 'Role tidak valid.',
    ],
  ];

  protected $skipValidation       = false;
  protected $cleanValidationRules = true;

  // Callbacks
  protected $allowCallbacks = true;
  protected $beforeInsert   = ['hashPassword'];
  protected $afterInsert    = [];
  protected $beforeUpdate   = ['hashPassword'];
  protected $afterUpdate    = [];
  protected $beforeFind     = [];
  protected $afterFind      = [];
  protected $beforeDelete   = [];
  protected $afterDelete    = [];

  /**
   * Hash password otomatis sebelum insert/update,
   * biar nggak kesimpen plain text.
   */
  protected function hashPassword(array $data)
  {
    if (! isset($data['data']['password'])) {
      return $data;
    }

    $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);

    return $data;
  }
}
