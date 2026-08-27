<?php

namespace App\Services;

use App\Models\District;
use App\Models\City;

class DistrictsService
{
  protected District $district;
  protected City $city;

  public function __construct()
  {
    $this->district = new District();
    $this->city     = new City();
  }

  public function storeDistrict(int $cityId)
  {
    $city = $this->city->find($cityId);

    if (! $city) {
      throw new \Exception('Kota tidak ditemukan.');
    }

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, env("rj_api") . "/destination/district/" . $city['external_id']);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
      'Key: ' . env("rj_api_key")
    ]);

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
      $error = curl_error($curl);
      curl_close($curl);
      throw new \Exception('cURL Error: ' . $error);
    }

    curl_close($curl);

    $data = json_decode($response, true);

    if (empty($data['data'])) {
      return false;
    }

    $districts = array_map(function ($item) use ($cityId) {
      return [
        'city_id'     => $cityId,
        'external_id' => $item['id'],
        'name'        => $item['name'],
      ];
    }, $data['data']);

    $this->district->upsertBatch($districts);

    return true;
  }

  /**
   * List districts dengan search & pagination.
   * Dipakai untuk halaman admin SSR sekaligus API dropdown (getList langsung).
   */
  public function getList(?string $name = null, ?int $cityId = null)
  {
    $district = $this->district
      ->select('districts.id, districts.name, districts.external_id, districts.city_id, districts.updated_at, cities.name as city_name')
      ->join('cities', 'cities.id = districts.city_id')
      ->when($name, function ($q) use ($name) {
        $q->like('districts.name', $name);
      })
      ->when($cityId, function ($q) use ($cityId) {
        $q->where('districts.city_id', $cityId);
      })
      ->orderBy('districts.name', 'ASC')
      ->paginate(10);

    $pager = $this->district->pager;

    return [$district, $pager];
  }
}
