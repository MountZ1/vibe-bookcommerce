<?php

namespace App\Services;

use App\Models\Province;

class ProvincesService
{
  protected Province $province;
  protected const CACHE_KEY = 'provinces_all';

  public function __construct()
  {
    $this->province = new Province();
  }

  public function storeProvince()
  {
    // Invalidate cache SEBELUM upsert
    cache()->delete(self::CACHE_KEY);

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, env("rj_api") . "/destination/province");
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

    $provinces = array_map(function ($item) {
      return [
        'external_id' => $item['id'],
        'name'        => $item['name'],
      ];
    }, $data['data']);

    $this->province->upsertBatch($provinces);

    return true;
  }

  public function getList(?string $name = null)
  {
    $province = $this->province->select('id, name, external_id, updated_at')
      ->when($name, function ($q) use ($name) {
        $q->like('name', $name);
      })
      ->orderBy('name', 'DESC')
      ->paginate(10);

    $pager = $this->province->pager;

    return [$province, $pager];
  }
}
