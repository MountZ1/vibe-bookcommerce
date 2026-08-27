<?php

namespace App\Models;

use CodeIgniter\Model;

class Role extends Model
{
  protected $table            = 'roles';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;
  protected $returnType       = 'array';
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields    = ['name'];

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
    'name' => 'required|min_length[3]|max_length[50]|is_unique[roles.name,id,{id}]',
  ];

  protected $validationMessages = [
    'name' => [
      'required'   => 'Nama role wajib diisi.',
      'min_length' => 'Nama role minimal 3 karakter.',
      'max_length' => 'Nama role maksimal 50 karakter.',
      'is_unique'  => 'Nama role "{value}" sudah dipakai.',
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
