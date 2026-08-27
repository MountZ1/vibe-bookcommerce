<?php

namespace App\Controllers\Commerce;

use App\Controllers\BaseController;
use App\Models\Cart;
use CodeIgniter\HTTP\ResponseInterface;

class CartController extends BaseController
{
  protected Cart $cartModel;

  public function __construct()
  {
    $this->cartModel = new Cart();
  }

  public function add()
  {
    if (!session()->get('isLoggedIn')) {
      return $this->response->setStatusCode(401)->setJSON([
        'success' => false,
        'message' => 'Silakan login terlebih dahulu.',
      ]);
    }

    $payload  = $this->request->getJSON(true);
    $bookId   = $payload['book_id'] ?? null;
    $quantity = (int) ($payload['quantity'] ?? 1);

    if (!$bookId) {
      return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'message' => 'Buku tidak valid.',
      ]);
    }

    $userId   = session()->get('user_id');
    $existing = $this->cartModel->where('user_id', $userId)->where('book_id', $bookId)->first();

    if ($existing) {
      $this->cartModel->update($existing['id'], ['quantity' => $existing['quantity'] + $quantity]);
    } else {
      $this->cartModel->insert(['user_id' => $userId, 'book_id' => $bookId, 'quantity' => $quantity]);
    }

    $cartCount = $this->cartModel->where('user_id', $userId)->countAllResults();

    return $this->response->setJSON([
      'success'    => true,
      'message'    => 'Berhasil ditambahkan ke keranjang.',
      'cart_count' => $cartCount,
    ]);
  }
}
