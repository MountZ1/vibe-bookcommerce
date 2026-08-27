<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Role;
use App\Models\User;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class AuthController extends BaseController
{
  protected User $user;
  protected Role $role;

  public function __construct()
  {
    $this->user = new User();
    $this->role = new Role();
  }

  public function register()
  {
    return view("commerce/auth/register");
  }

  public function login()
  {
    return view("commerce/auth/login");
  }

  public function authenticate()
  {
    $email    = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $user = $this->user
      ->select('users.*, roles.name as role_name')
      ->join('roles', 'roles.id = users.role_id', 'inner')
      ->where('email', $email)
      ->first();

    // User tidak ditemukan
    if (!$user) {
      return redirect()->back()
        ->withInput()
        ->with('error', 'Email atau password salah.');
    }

    // Cek apakah user sudah dinonaktifkan
    if (!empty($user['deleted_at'])) {
      return redirect()->back()
        ->withInput()
        ->with('error', 'Akun ini telah dinonaktifkan, silakan hubungi support jika ini keliru.');
    }

    // Verifikasi password
    if (!password_verify($password, $user['password'])) {
      return redirect()->back()
        ->withInput()
        ->with('error', 'Email atau password salah.');
    }

    // Password cocok → set session
    session()->set([
      'user_id'    => $user['id'],
      'name'       => $user['name'],
      'email'      => $user['email'],
      'role'       => $user['role_name'],
      'isLoggedIn' => true,
    ]);

    if ($user['role_name'] == 'buyer') {
      return redirect()->to('/')->with('success', 'Berhasil masuk.');
    } else {
      return redirect()->to('/admin/books')->with('success', 'Berhasil masuk.');
    }
  }

  public function makeUser()
  {
    $buyer = $this->getBuyerRole();
    $buyerId = isset($buyer['id']) ? (int) $buyer['id'] : null;

    $data = [
      'name' => $this->request->getPost('name'),
      'email' => $this->request->getPost('email'),
      'password' => $this->request->getPost('password'),
      'role_id' => $buyerId
    ];
    //dd($data);

    if (! $this->user->insert($data)) {
      return redirect()->back()
        ->withInput()
        ->with('errors', $this->user->errors());
    }

    return redirect()->to('/login')->with('success', 'Berhasil membuat pengguna baru');
  }

  public function logout()
  {
    session()->destroy();
    return redirect()->to('/login')->with('success', 'Berhasil keluar.');
  }

  protected function getBuyerRole(): ?array
  {
    $cache = Services::cache();

    $buyer = $cache->get('role_buyer');

    if ($buyer === null) {
      $buyer = $this->role
        ->select('id, name')
        ->where('name', 'buyer')
        ->first();

      $cache->save('role_buyer', $buyer, 0);
    }

    return $buyer;
  }
}
