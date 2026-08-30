<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\ProvincesService;
use CodeIgniter\HTTP\ResponseInterface;

class ProvinceController extends BaseController
{
  protected ProvincesService $provincesService;

  public function __construct()
  {
    $this->provincesService = new ProvincesService();
  }

  public function apiList()
  {
    $name = $this->request->getGet('name') ?? $this->request->getGet('search');

    [$provinces, $pager] = $this->provincesService->getList($name);

    return $this->response->setJSON([
      'status' => true,
      'data'   => $provinces,
    ]);
  }
}
