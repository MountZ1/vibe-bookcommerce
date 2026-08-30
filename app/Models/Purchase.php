<?php

namespace App\Models;

use CodeIgniter\Model;

class Purchase extends Model
{
  protected $table            = 'purchases';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;
  protected $returnType       = 'array';
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields = [
    'user_id',
    'expedition_id',
    'invoice_number',
    'subtotal',
    'shipping_cost',
    'total_price',
    'status',
    'purchased_at',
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
    'user_id'         => 'required|is_natural_no_zero',
    'invoice_number'  => 'required|is_unique[purchases.invoice_number]',
    'subtotal'        => 'required|decimal',
    'shipping_cost'   => 'required|decimal',
    'total_price'     => 'required|decimal',
    'status'          => 'required|in_list[pending,paid,shipped,completed,cancelled]',
  ];
  protected $validationMessages   = [];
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
