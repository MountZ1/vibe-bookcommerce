<?php

namespace App\Services;

use App\Models\City;
use App\Models\Province;

class CitiesService
{
  protected City $city;
  protected Province $province;

  public function __construct()
  {
    $this->city     = new City();
    $this->province = new Province();
  }

  public function storeCity(int $provinceId)
  {
    $province = $this->province->find($provinceId);

    if (! $province) {
      throw new \Exception('Provinsi tidak ditemukan.');
    }

    // Invalidate cache sebelum upsert (kalau nanti ditambah cache per provinsi)
    cache()->delete('cities_province_' . $provinceId);

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, env("rj_api") . "/destination/city/" . $province['external_id']);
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

    $cities = array_map(function ($item) use ($provinceId) {
      return [
        'province_id' => $provinceId,
        'external_id' => $item['id'],
        'name'        => $item['name'],
      ];
    }, $data['data']);

    $this->city->upsertBatch($cities);

    return true;
  }

  public function getList(?string $name = null, ?int $provinceId = null)
  {
    $city = $this->city
      ->select('cities.id, cities.name, cities.external_id, cities.province_id, cities.updated_at, provinces.name as province_name')
      ->join('provinces', 'provinces.id = cities.province_id')
      ->when($name, function ($q) use ($name) {
        $q->like('cities.name', $name);
      })
      ->when($provinceId, function ($q) use ($provinceId) {
        $q->where('cities.province_id', $provinceId);
      })
      ->orderBy('cities.name', 'ASC')
      ->paginate(10);

    $pager = $this->city->pager;

    return [$city, $pager];
  }
}
