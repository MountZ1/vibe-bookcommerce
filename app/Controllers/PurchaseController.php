<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Purchase;
use App\Models\PurchaseDetail;

class PurchaseController extends BaseController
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
    $status = $this->request->getGet('status');
    $search = $this->request->getGet('search');

    $builder = $this->purchase
      ->select('purchases.*, users.name as user_name, users.email as user_email, expeditions.name as expedition_name')
      ->join('users', 'users.id = purchases.user_id', 'left')
      ->join('expeditions', 'expeditions.id = purchases.expedition_id', 'left');

    if (!empty($status)) {
      $builder->where('purchases.status', $status);
    }

    if (!empty($search)) {
      $builder->groupStart()
        ->like('purchases.invoice_number', $search)
        ->orLike('users.name', $search)
        ->groupEnd();
    }

    $purchases = $builder->orderBy('purchases.created_at', 'DESC')->paginate(10);
    $pager     = $this->purchase->pager;

    return view('admin/purchases/index', [
      'purchases' => $purchases,
      'pager'     => $pager,
      'status'    => $status,
      'search'    => $search,
    ]);
  }

  public function show($id)
  {
    $purchase = $this->purchase
      ->select('purchases.*, users.name as user_name, users.email as user_email, expeditions.name as expedition_name, expeditions.code as expedition_code')
      ->join('users', 'users.id = purchases.user_id', 'left')
      ->join('expeditions', 'expeditions.id = purchases.expedition_id', 'left')
      ->where('purchases.id', $id)
      ->first();

    if (!$purchase) {
      return redirect()->to('/admin/purchases')->with('error', 'Pesanan tidak ditemukan.');
    }

    $items = $this->purchaseDetail
      ->select('purchase_details.*, books.slug, books.image, books.title')
      ->join('books', 'books.id = purchase_details.book_id', 'left')
      ->where('purchase_details.purchase_id', $id)
      ->findAll();
    //dd($items);

    return view('admin/purchases/show', [
      'purchase' => $purchase,
      'items'    => $items,
    ]);
  }

  public function updateStatus($id)
  {
    $purchase = $this->purchase->find($id);

    if (!$purchase) {
      return redirect()->to('/admin/purchases')->with('error', 'Pesanan tidak ditemukan.');
    }

    $status = $this->request->getPost('status');

    $validStatuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];

    if (!in_array($status, $validStatuses, true)) {
      return redirect()->back()->with('error', 'Status tidak valid.');
    }

    $this->purchase->update($id, ['status' => $status]);

    return redirect()->to('/admin/purchases/' . $id)->with('success', 'Status pesanan berhasil diperbarui.');
  }
}
