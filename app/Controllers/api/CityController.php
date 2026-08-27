<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\CitiesService;
use CodeIgniter\HTTP\ResponseInterface;

class CityController extends BaseController
{
  protected CitiesService $citiesService;

  public function __construct()
  {
    $this->citiesService = new CitiesService();
  }
  /**
   * GET /api/common/cities?name=...
   * Dipakai untuk dropdown/autocomplete. Ambil bagian data-nya saja dari getList().
   */
  public function apiList()
  {
    $name = $this->request->getGet('name');

    [$cities] = $this->citiesService->getList($name);

    return $this->response->setJSON([
      'status' => true,
      'data'   => $cities,
    ]);
  }
}
