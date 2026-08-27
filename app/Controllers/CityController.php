<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\CitiesService;

class CityController extends BaseController
{
  protected CitiesService $citiesService;

  public function __construct()
  {
    $this->citiesService = new CitiesService();
  }

  public function index()
  {
    $name = $this->request->getGet('name');

    [$cities, $pager] = $this->citiesService->getList($name);

    return view('admin/wilayahs/cities/index', [
      'title'  => 'Cities',
      'cities' => $cities,
      'pager'  => $pager,
      'name'   => $name,
    ]);
  }

  public function sync()
  {
    $provinceId = $this->request->getPost('province_id');

    if (empty($provinceId)) {
      return redirect()->back()->with('errors', 'Provinsi wajib dipilih.');
    }

    try {
      $result = $this->citiesService->storeCity((int) $provinceId);

      if (! $result) {
        return redirect()->back()->with('errors', 'Tidak ada data yang diterima dari API.');
      }

      return redirect()->to('admin/cities')->with('success', 'Data kota berhasil disinkronkan.');
    } catch (\Exception $e) {
      return redirect()->back()->with('errors', 'Gagal sinkronisasi: ' . $e->getMessage());
    }
  }
}
