<?php

namespace App\Controllers\Commerce;

use App\Controllers\BaseController;
use App\Models\Purchase;
use App\Models\PurchaseDetail;

class OrderController extends BaseController
{
  protected Purchase $purchase;
  protected PurchaseDetail $purchaseDetail;

  public function __construct()
  {
    $this->purchase       = new Purchase();
    $this->purchaseDetail = new PurchaseDetail();
  }

  public function index()
  {
    $userId = session()->get('user_id');

    $purchases = $this->purchase
      ->select('purchases.*, expeditions.name as expedition_name')
      ->join('expeditions', 'expeditions.id = purchases.expedition_id', 'left')
      ->where('purchases.user_id', $userId)
      ->orderBy('purchases.created_at', 'DESC')
      ->paginate(10);

    $pager = $this->purchase->pager;

    return view('commerce/orders/index', [
      'purchases' => $purchases,
      'pager'     => $pager,
    ]);
  }

  public function show($id)
  {
    $userId = session()->get('user_id');

    $purchase = $this->purchase
      ->select('purchases.*, expeditions.name as expedition_name, expeditions.code as expedition_code')
      ->join('expeditions', 'expeditions.id = purchases.expedition_id', 'left')
      ->where('purchases.id', $id)
      ->where('purchases.user_id', $userId) // pastikan cuma bisa lihat order milik sendiri
      ->first();

    if (!$purchase) {
      return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
    }

    $items = $this->purchaseDetail
      ->select('purchase_details.*, books.slug, books.image, books.title')
      ->join('books', 'books.id = purchase_details.book_id', 'left')
      ->where('purchase_details.purchase_id', $id)
      ->findAll();

    return view('commerce/orders/show', [
      'purchase' => $purchase,
      'items'    => $items,
    ]);
  }
}
