<?php

namespace App\Controllers\Commerce;

use App\Controllers\BaseController;
use App\Models\Profile;
use App\Models\Province;
use App\Models\City;
use App\Models\District;

class ProfileController extends BaseController
{
  protected Profile $profile;

  public function __construct()
  {
    $this->profile = new Profile();
  }

  public function edit()
  {
    $userId  = session()->get('user_id');
    $profile = $this->profile->select('profiles.*, users.name as full_name')->join('users', 'users.id = profiles.user_id')->where('profiles.user_id', $userId)->first();

    $province = $city = $district = null;

    if ($profile) {
      if (!empty($profile['province_id'])) {
        $province = (new Province())->find($profile['province_id']);
      }
      if (!empty($profile['city_id'])) {
        $city = (new City())->find($profile['city_id']);
      }
      if (!empty($profile['district_id'])) {
        $district = (new District())->find($profile['district_id']);
      }
    }

    return view('commerce/profiles/profile', [
      'profile'  => $profile,
      'province' => $province,
      'city'     => $city,
      'district' => $district,
    ]);
  }

  public function update()
  {
    $userId   = session()->get('user_id');
    $existing = $this->profile->where('user_id', $userId)->first();

    $data = [
      'user_id'     => $userId,
      'full_name'   => $this->request->getPost('full_name'),
      'phone'       => $this->request->getPost('phone'),
      'address'     => $this->request->getPost('address'),
      'province_id' => $this->request->getPost('province_id'),
      'city_id'     => $this->request->getPost('city_id'),
      'district_id' => $this->request->getPost('district_id'),
      'postal_code' => $this->request->getPost('postal_code'),
    ];

    if ($existing) {
      $data['id'] = $existing['id'];
    }

    if (! $this->profile->save($data)) {
      return redirect()->back()
        ->withInput()
        ->with('errors', $this->profile->errors());
    }

    return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
  }
}
