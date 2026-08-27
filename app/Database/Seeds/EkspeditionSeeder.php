<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EkspeditionSeeder extends Seeder
{
  public function run()
  {
    $expeditions = [
      ['code' => 'jne',       'name' => 'JNE'],
      ['code' => 'sicepat',   'name' => 'SiCepat'],
      ['code' => 'ide',       'name' => 'ID Express'],
      ['code' => 'sap',       'name' => 'SAP Express'],
      ['code' => 'jnt',       'name' => 'J&T Express'],
      ['code' => 'ninja',     'name' => 'Ninja Xpress'],
      ['code' => 'tiki',      'name' => 'TIKI'],
      ['code' => 'lion',      'name' => 'Lion Parcel'],
      ['code' => 'anteraja',  'name' => 'AnterAja'],
      ['code' => 'pos',       'name' => 'POS Indonesia'],
      ['code' => 'ncs',       'name' => 'Nusantara Card Semesta (NCS)'],
      ['code' => 'rex',       'name' => 'Royal Express Indonesia (REX)'],
      ['code' => 'rpx',       'name' => 'RPX'],
      ['code' => 'sentral',   'name' => 'Sentral Cargo'],
      ['code' => 'star',      'name' => 'Star Cargo'],
      ['code' => 'wahana',    'name' => 'Wahana Prestasi Logistik'],
      ['code' => 'dse',       'name' => '21 Express (DSE)'],
    ];

    $data = [];
    $now  = date('Y-m-d H:i:s');

    foreach ($expeditions as $exp) {
      $data[] = [
        'name'       => $exp['name'],
        'code'       => $exp['code'],
        'is_active'  => 1,
      ];
    }

    $this->db->table('expeditions')->insertBatch($data);

    echo count($data) . " ekspedisi berhasil di-seed.\n";
  }
}
