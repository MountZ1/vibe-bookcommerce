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

  public function index()
  {
    if (!session()->get('isLoggedIn')) {
      return redirect()->to("/login");
    }

    return view("Commerce/cart/index", [
      'cartItems' => $this->cartModel
        ->select('carts.*, books.title as title, books.slug as slug, books.image as image, books.price as price, authors.name as author_name')
        ->join('books', 'books.id = carts.book_id', 'inner')
        ->join('authors', 'books.author_id = authors.id')
        ->where('carts.user_id', session()->get('user_id'))
        ->findAll(),
    ]);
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

  public function update()
  {
    $userId  = session()->get('user_id');
    $cartId  = $this->request->getJSON()->cart_id ?? null;
    $qty     = (int) ($this->request->getJSON()->quantity ?? 1);

    if (!$cartId || $qty < 1) {
      return $this->response->setJSON(['success' => false, 'message' => 'Data tidak valid.']);
    }

    $item = $this->cartModel->where('id', $cartId)->where('user_id', $userId)->first();

    if (!$item) {
      return $this->response->setJSON(['success' => false, 'message' => 'Item tidak ditemukan.']);
    }

    $this->cartModel->update($cartId, ['quantity' => $qty]);

    $cartCount = $this->cartModel->where('user_id', $userId)->countAllResults();

    return $this->response->setJSON([
      'success'    => true,
      'cart_count' => $cartCount,
    ]);
  }

  public function remove()
  {
    $userId = session()->get('user_id');
    $cartId = $this->request->getJSON()->cart_id ?? null;

    if (!$cartId) {
      return $this->response->setJSON(['success' => false, 'message' => 'Data tidak valid.']);
    }

    $item = $this->cartModel->where('id', $cartId)->where('user_id', $userId)->first();

    if (!$item) {
      return $this->response->setJSON(['success' => false, 'message' => 'Item tidak ditemukan.']);
    }

    $this->cartModel->delete($cartId);

    $cartCount = $this->cartModel->where('user_id', $userId)->countAllResults();

    return $this->response->setJSON([
      'success'    => true,
      'cart_count' => $cartCount,
    ]);
  }
}
