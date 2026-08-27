<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Role;

class UserController extends BaseController
{
  protected User $userModel;
  protected Role $roleModel;
  public function __construct()
  {
    $this->userModel = new User();
    $this->roleModel = new Role();
  }
  /**
   * Tampilkan daftar user, lengkap dengan nama role (join).
   */
  public function index()
  {
    $data = [
      'title' => 'Pengguna',
      'users' => $this->userModel
        ->select('users.id, users.name, users.email, users.role_id, roles.name as role_name')
        ->join('roles', 'roles.id = users.role_id', 'left')
        ->orderBy('users.id', 'DESC')
        ->paginate(10),
      'pager' => $this->userModel->pager,
      'roles' => $this->roleModel->findAll(),
    ];
    return view('admin/user/index', $data);
  }
  /**
   * Simpan user baru.
   */
  public function create()
  {
    $data = [
      'name'     => $this->request->getPost('name'),
      'email'    => $this->request->getPost('email'),
      'password' => $this->request->getPost('password'),
      'role_id'  => $this->request->getPost('role_id') ?: null,
    ];
    if (! $this->userModel->insert($data)) {
      return redirect()->back()
        ->withInput()
        ->with('errors', $this->userModel->errors());
    }
    return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil ditambahkan.');
  }
  /**
   * Update user. Password bersifat opsional -
   * kalau dikosongkan, password lama tetap dipakai.
   */
  public function update($id = null)
  {
    $user = $this->userModel->find($id);
    if (! $user) {
      return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
    }

    // Override rule email khusus update: unique tapi exclude row user ini sendiri
    $this->userModel->setValidationRule(
      'email',
      "required|valid_email|is_unique[users.email,id,{$id}]"
    );

    $data = [
      'name'    => $this->request->getPost('name'),
      'email'   => $this->request->getPost('email'),
      'role_id' => $this->request->getPost('role_id') ?: null,
    ];
    // Cuma masukin password ke $data kalau diisi.
    // Kalau key 'password' nggak ada di $data, validasi 'required'
    // otomatis di-skip (karena cleanValidationRules = true di Model),
    // dan callback hashPassword juga otomatis nggak jalan.
    $password = $this->request->getPost('password');
    if (! empty($password)) {
      $data['password'] = $password;
    }
    if (! $this->userModel->update($id, $data)) {
      return redirect()->back()
        ->withInput()
        ->with('errors', $this->userModel->errors());
    }
    return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil diperbarui.');
  }
  /**
   * Hapus user (soft delete, karena useSoftDeletes = true di Model).
   */
  public function delete($id = null)
  {
    $user = $this->userModel->find($id);
    if (! $user) {
      return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
    }
    $this->userModel->delete($id);
    return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
  }
}
