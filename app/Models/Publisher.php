<?php

namespace App\Models;

use CodeIgniter\Model;

class Publisher extends Model
{
  protected $table            = 'publishers';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;
  protected $returnType       = 'array';
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields    = ['name', 'slug'];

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
  protected $validationRules      = [
    'name' => 'required|min_length[3]|is_unique[publishers.name,id,{id}]',
  ];
  protected $validationMessages   = [
    'name' => [
      'required' => 'Nama wajib diisi',
      'min_length' => 'Panjang minimal nama 3 karakter',
      'is_unique' => 'Kategory dengan nama yang sama ditemukan'
    ]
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
    $data['data']['slug'] = slugger($data['data']['name']);

    return $data;
  }
}
