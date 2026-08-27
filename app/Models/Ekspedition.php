<?php

namespace App\Models;

use CodeIgniter\Model;

class Ekspedition extends Model
{
  protected $table            = 'expeditions';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;
  protected $returnType       = 'array';
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields    = ['name', 'code', 'is_active'];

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
    'name'      => 'required|string|min_length[2]|is_unique[expeditions.name,id,{id}]',
    'code'      => 'required|string|is_unique[expeditions.code,id,{id}]',
    'is_active' => 'permit_empty|in_list[0,1]',
  ];

  protected $validationMessages = [
    'name' => [
      'required'   => 'Nama wajib diisi',
      'min_length' => 'Panjang minimal nama 2 karakter', // sebelumnya pesan bilang "3", tapi rule-nya min_length[2] — sebaiknya konsisten
      'is_unique'  => 'Ekspedisi dengan nama yang sama ditemukan',
    ],
    'code' => [
      'required'  => 'Kode ekspedisi wajib diisi',
      'is_unique' => 'Kode ekspedisi yang sama ditemukan',
    ],
    'is_active' => [
      'in_list' => 'Status aktif harus bernilai 0 atau 1',
    ],
  ];
  protected $skipValidation       = false;
  protected $cleanValidationRules = true;

  // Callbacks
  protected $allowCallbacks = true;
  protected $beforeInsert   = [];
  protected $afterInsert    = ['cachingAsConfig'];
  protected $beforeUpdate   = [];
  protected $afterUpdate    = ['cachingAsConfig'];
  protected $beforeFind     = [];
  protected $afterFind      = [];
  protected $beforeDelete   = [];
  protected $afterDelete    = ['cachingAsConfig'];

  protected function cachingAsConfig()
  {
    $cacheKey = 'config_ekspeditions';
    if (cache()->get($cacheKey) == null) {
      cache()->delete($cacheKey);
    }

    return cache()->remember($cacheKey, 0, function () {
      return $this->select('code')->findAll();
    });
  }
}
