<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\ProvincesService;

class ProvinceController extends BaseController
{
  protected ProvincesService $provincesService;

  public function __construct()
  {
    $this->provincesService = new ProvincesService();
  }

  public function index()
  {
    $name = $this->request->getGet('name');

    [$provinces, $pager] = $this->provincesService->getList($name);

    return view('admin/wilayahs/provinces/index', [
      'title' => 'Provinces',
      'provinces' => $provinces,
      'pager'     => $pager,
      'name'      => $name,
    ]);
  }

  public function sync()
  {
    try {
      $result = $this->provincesService->storeProvince();

      if (! $result) {
        return redirect()->back()
          ->with('errors', 'Tidak ada data yang diterima dari API.');
      }

      return redirect()->to('admin/provinces')
        ->with('success', 'Data provinsi berhasil disinkronkan.');
    } catch (\Exception $e) {
      return redirect()->back()
        ->with('errors', 'Gagal sinkronisasi: ' . $e->getMessage());
    }
  }
}
