<?php

namespace App\Controllers\Commerce;

use App\Controllers\BaseController;
use App\Services\CitiesService;
use App\Services\DistrictsService;

class ProfileGeographyController extends BaseController
{
  public function cities()
  {
    $provinceId = $this->request->getGet('province_id');
    $search     = $this->request->getGet('search');

    if (empty($provinceId)) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'province_id wajib diisi.',
        'data'    => [],
      ]);
    }

    $service = new CitiesService();
    [$cities] = $service->getList($search, (int) $provinceId);

    // Data lokal kosong -> coba sync dari RajaOngkir dulu
    if (empty($cities)) {
      $synced = $this->syncOnce(
        "cities_synced_province_{$provinceId}",
        fn() => $service->storeCity((int) $provinceId)
      );

      if ($synced) {
        [$cities] = $service->getList($search, (int) $provinceId);
      }
    }

    return $this->response->setJSON(['success' => true, 'data' => $cities]);
  }

  public function districts()
  {
    $cityId = $this->request->getGet('city_id');
    $search = $this->request->getGet('search');

    if (empty($cityId)) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'city_id wajib diisi.',
        'data'    => [],
      ]);
    }

    $service = new DistrictsService();
    [$districts] = $service->getList($search, (int) $cityId);

    if (empty($districts)) {
      $synced = $this->syncOnce(
        "districts_synced_city_{$cityId}",
        fn() => $service->storeDistrict((int) $cityId)
      );

      if ($synced) {
        [$districts] = $service->getList($search, (int) $cityId);
      }
    }

    return $this->response->setJSON(['success' => true, 'data' => $districts]);
  }

  /**
   * Cegah hit API eksternal berulang kali dalam rentang waktu singkat
   * kalau memang datanya kosong permanen (misal RajaOngkir tidak punya data untuk region ini).
   */
  protected function syncOnce(string $flagKey, callable $syncFn): bool
  {
    if (cache()->get($flagKey) === 'done') {
      return false; // sudah pernah dicoba baru-baru ini, jangan hit API lagi
    }

    try {
      $result = (bool) $syncFn();
    } catch (\Throwable $e) {
      log_message('error', 'Sync gagal untuk key ' . $flagKey . ': ' . $e->getMessage());
      $result = false;
    }

    cache()->save($flagKey, 'done', 3600); // flag berlaku 1 jam

    return $result;
  }
}
