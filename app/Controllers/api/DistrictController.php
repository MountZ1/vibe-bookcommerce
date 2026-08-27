<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\DistrictsService;
use CodeIgniter\HTTP\ResponseInterface;

class DistrictController extends BaseController
{
  protected DistrictsService $districtsService;

  public function __construct()
  {
    $this->districtsService = new DistrictsService();
  }
  /**
   * GET /api/common/districts?name=...
   * Dipakai untuk dropdown/autocomplete. Ambil bagian data-nya saja dari getList().
   */
  public function apiList()
  {
    $name = $this->request->getGet('name');

    [$districts] = $this->districtsService->getList($name);

    return $this->response->setJSON([
      'status' => true,
      'data'   => $districts,
    ]);
  }
}
