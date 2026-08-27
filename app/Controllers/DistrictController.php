<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\DistrictsService;

class DistrictController extends BaseController
{
  protected DistrictsService $districtsService;

  public function __construct()
  {
    $this->districtsService = new DistrictsService();
  }

  public function index()
  {
    $name = $this->request->getGet('name');

    [$districts, $pager] = $this->districtsService->getList($name);

    return view('admin/wilayahs/districts/index', [
      'title'     => 'Districts',
      'districts' => $districts,
      'pager'     => $pager,
      'name'      => $name,
    ]);
  }

  public function sync()
  {
    $cityId = $this->request->getPost('city_id');

    if (empty($cityId)) {
      return redirect()->back()->with('errors', 'Kota wajib dipilih.');
    }

    try {
      $result = $this->districtsService->storeDistrict((int) $cityId);

      if (! $result) {
        return redirect()->back()->with('errors', 'Tidak ada data yang diterima dari API.');
      }

      return redirect()->to('admin/districts')->with('success', 'Data kecamatan berhasil disinkronkan.');
    } catch (\Exception $e) {
      return redirect()->back()->with('errors', 'Gagal sinkronisasi: ' . $e->getMessage());
    }
  }
}
