<?php

namespace App\Controllers\Commerce;

use App\Controllers\BaseController;
use App\Models\Cart;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Profile;
use App\Models\Province;
use App\Models\City;
use App\Models\District;
use App\Models\Ekspedition;
use CodeIgniter\Debug\Toolbar\Collectors\Logs;

class CheckoutController extends BaseController
{
  protected Cart $cart;
  protected Purchase $purchase;
  protected PurchaseDetail $purchaseDetail;
  protected Profile $profile;
  protected District $district;
  protected Ekspedition $ekspedition;

  public function __construct()
  {
    $this->cart           = new Cart();
    $this->purchase       = new Purchase();
    $this->purchaseDetail = new PurchaseDetail();
    $this->profile        = new Profile();
    $this->district = new District();
    $this->ekspedition = new Ekspedition();
  }

  /**
   * Terima pilihan item dari halaman cart (checkbox), simpan di session,
   * lalu kasih redirect_url ke halaman review checkout.
   */
  public function store()
  {
    $bookIds = $this->request->getJSON()->product_id ?? [];

    if (empty($bookIds)) {
      return $this->response->setJSON(['success' => false, 'message' => 'Tidak ada produk dipilih.']);
    }

    session()->set('checkout_book_ids', $bookIds);

    return $this->response->setJSON([
      'success'      => true,
      'redirect_url' => '/checkout',
    ]);
  }

  /**
   * Halaman review checkout: item terpilih, alamat dari profile,
   * dan opsi kurir yang sudah dihitung + dicache sekaligus di sini.
   */
  public function index()
  {
    $userId  = session()->get('user_id');
    $bookIds = session()->get('checkout_book_ids') ?? [];

    if (empty($bookIds)) {
      return redirect()->to('/cart')->with('error', 'Tidak ada item untuk checkout.');
    }

    $items = $this->cart
      ->select('carts.id as cart_id, carts.quantity, books.id as book_id, books.title, books.slug, books.image, books.price, books.weight')
      ->join('books', 'books.id = carts.book_id', 'inner')
      ->where('carts.user_id', $userId)
      ->whereIn('carts.book_id', $bookIds)
      ->findAll();

    if (empty($items)) {
      return redirect()->to('/cart')->with('error', 'Item checkout tidak ditemukan.');
    }

    $subtotal    = 0;
    $totalWeight = 0;
    foreach ($items as $item) {
      $subtotal    += $item['price'] * $item['quantity'];
      $totalWeight += ($item['weight'] ?? 0) * $item['quantity'];
    }
    $totalWeight = max($totalWeight, 1000); // minimal 1kg

    $profile = $this->profile
      ->select('profiles.*, users.name as full_name')
      ->join('users', 'users.id = profiles.user_id')
      ->where('profiles.user_id', $userId)
      ->first();

    if (!$profile || empty($profile['province_id']) || empty($profile['city_id']) || empty($profile['district_id'])) {
      return redirect()->to('/profile')->with('error', 'Lengkapi alamat profil kamu terlebih dahulu sebelum checkout.');
    }

    $province = (new Province())->find($profile['province_id']);
    $city     = (new City())->find($profile['city_id']);
    $district = (new District())->find($profile['district_id']);

    $shippingOptions = $this->getShippingOptions($profile['district_id'], $totalWeight);

    return view('commerce/checkout/index', [
      'items'           => $items,
      'subtotal'        => $subtotal,
      'profile'         => $profile,
      'province'        => $province,
      'city'            => $city,
      'district'        => $district,
      'shippingOptions' => $shippingOptions,
    ]);
  }

  /**
   * Proses buat purchase dari item + kurir yang sudah direview.
   */
  public function process()
  {
    $userId       = session()->get('user_id');
    $bookIds      = session()->get('checkout_book_ids') ?? [];
    $expeditionId = $this->request->getPost('expedition_id');

    if (empty($bookIds) || empty($expeditionId)) {
      return redirect()->to('/checkout')->with('error', 'Lengkapi pilihan kurir terlebih dahulu.');
    }

    $items = $this->cart
      ->select('carts.id as cart_id, carts.quantity, books.id as book_id, books.title, books.price, books.weight')
      ->join('books', 'books.id = carts.book_id', 'inner')
      ->where('carts.user_id', $userId)
      ->whereIn('carts.book_id', $bookIds)
      ->findAll();

    if (empty($items)) {
      return redirect()->to('/cart')->with('error', 'Item checkout tidak ditemukan.');
    }

    $profile = $this->profile->where('user_id', $userId)->first();

    if (!$profile) {
      return redirect()->to('/profile')->with('error', 'Lengkapi profil kamu terlebih dahulu.');
    }

    $subtotal    = 0;
    $totalWeight = 0;
    foreach ($items as $item) {
      $subtotal    += $item['price'] * $item['quantity'];
      $totalWeight += ($item['weight'] ?? 0) * $item['quantity'];
    }
    $totalWeight = max($totalWeight, 1000);

    $cacheKey = "shipping_{$profile['district_id']}_{$totalWeight}";
    $results  = cache()->get($cacheKey);

    if ($results === null || empty($results)) {
      return redirect()->to('/checkout')->with('error', 'Sesi ongkir kadaluarsa, silakan buka ulang halaman checkout.');
    }

    $selectedExpedition = $this->ekspedition->find($expeditionId);

    if (!$selectedExpedition) {
      return redirect()->to('/checkout')->with('error', 'Ekspedisi tidak valid.');
    }

    $matchedResult = null;
    foreach ($results as $result) {
      if (($result['code'] ?? null) === $selectedExpedition['code']) {
        $matchedResult = $result;
        break;
      }
    }

    if (!$matchedResult) {
      return redirect()->to('/checkout')->with('error', 'Pilihan kurir tidak valid, silakan pilih ulang.');
    }

    $shippingCost = $matchedResult['cost'];
    $totalPrice   = $subtotal + $shippingCost;

    $db = \Config\Database::connect();
    $db->transStart();

    $this->purchase->insert([
      'user_id'        => $userId,
      'expedition_id'  => $expeditionId,
      'invoice_number' => 'INV-' . strtoupper(bin2hex(random_bytes(5))),
      'subtotal'       => $subtotal,
      'shipping_cost'  => $shippingCost,
      'total_price'    => $totalPrice,
      'status'         => 'pending',
      'purchased_at'   => date('Y-m-d H:i:s'),
    ]);

    $purchaseId = $this->purchase->getInsertID();

    foreach ($items as $item) {
      $this->purchaseDetail->insert([
        'purchase_id' => $purchaseId,
        'book_id'     => $item['book_id'],
        'quantity'    => $item['quantity'],
        'price'       => $item['price'],
        'subtotal'    => $item['price'] * $item['quantity'],
      ]);

      // Hapus item dari cart setelah jadi purchase
      $this->cart->delete($item['cart_id']);
    }

    $db->transComplete();

    if ($db->transStatus() === false) {
      return redirect()->to('/checkout')->with('error', 'Gagal membuat pesanan, silakan coba lagi.');
    }

    session()->remove('checkout_book_ids');

    return redirect()->to('/orders/' . $purchaseId)->with('success', 'Pesanan berhasil dibuat.');
  }
  /**
   * Hitung ongkir untuk semua ekspedisi yang tersedia, cache per kombinasi
   * (origin, destination, weight, expedition) supaya tidak hit API RajaOngkir
   * berulang, dan supaya bisa divalidasi ulang di process() tanpa trust input client.
   */
  protected function getShippingOptions(int $destinationDistrictId, int $weight): array
  {
    $origin = $this->district->select('external_id')->where('name', 'Banyumanik')->first();

    if (!$origin) {
      return [];
    }

    $originExternalId = $origin['external_id'];

    $expeditionCodes = cache()->get('config_ekspeditions');
    $codes = array_column($expeditionCodes, 'code');
    $courierParam = implode(':', $codes);

    $cacheKey = "shipping_{$destinationDistrictId}_{$weight}";
    $results  = cache()->get($cacheKey);

    if ($results === null) {

      $body = [
        'origin'      => $originExternalId,
        'destination' => $destinationDistrictId,
        'weight'      => $weight,
        'courier'     => $courierParam,
        'price'       => 'lowest',
      ];
      //dd($body);
      $curl = curl_init();

      curl_setopt_array($curl, [
        CURLOPT_URL            => env("rj_api") . "/calculate/domestic-cost",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($body),
        CURLOPT_HTTPHEADER     => [
          'key: ' . env("rj_api_key"),
          'content-type: application/x-www-form-urlencoded'
        ],
      ]);
      $response = curl_exec($curl);
      //dd($response);
      //$err = curl_error($curl);

      curl_close($curl);

      $data = json_decode($response, true);
      $results = $data['data'] ?? [];

      cache()->save($cacheKey, $results, 21600);
    }

    $expeditionModel = new \App\Models\Ekspedition();
    $expeditionRows  = $expeditionModel->whereIn('code', $codes)->findAll();
    $expeditionByCode = [];
    foreach ($expeditionRows as $row) {
      $expeditionByCode[$row['code']] = $row;
    }

    $options = [];
    foreach ($results as $result) {
      $code = $result['code'] ?? null;

      if (!$code || !isset($expeditionByCode[$code])) {
        continue;
      }

      $expedition = $expeditionByCode[$code];

      $options[$expedition['id']] = [
        'name'    => $expedition['name'],
        'service' => $result['service'] ?? '-',
        'cost'    => $result['cost'] ?? 0,
        'etd'     => $result['etd'] ?? '-',
      ];
    }

    return $options;
  }
}
