<?php

namespace App\Controllers;

use App\Models\Role;

class RoleController extends BaseController
{
  protected Role $roleModel;

  public function __construct()
  {
    $this->roleModel = new Role();
  }

  /**
   * Tampilkan daftar role.
   */
  public function index()
  {
    $data = [
      'title' => 'Role',
      'roles' => $this->roleModel->orderBy('id', 'DESC')->paginate(10),
      'pager' => $this->roleModel->pager
    ];

    return view('admin/role/index', $data);
  }

  /**
   * Simpan role baru.
   */
  public function create()
  {
    $data = [
      'name' => $this->request->getPost('name'),
    ];

    if (! $this->roleModel->insert($data)) {
      // Validasi gagal, balik ke index dengan pesan error + input lama
      return redirect()->back()
        ->withInput()
        ->with('errors', $this->roleModel->errors());
    }

    return redirect()->to('/admin/role')->with('success', 'Role berhasil ditambahkan.');
  }

  /**
   * Update role yang sudah ada.
   */
  public function update($id = null)
  {
    $role = $this->roleModel->find($id);

    if (! $role) {
      return redirect()->to('/admin/role')->with('error', 'Role tidak ditemukan.');
    }

    $data = [
      'name' => $this->request->getPost('name'),
    ];

    if (! $this->roleModel->update($id, $data)) {
      return redirect()->back()
        ->withInput()
        ->with('errors', $this->roleModel->errors());
    }

    return redirect()->to('/admin/role')->with('success', 'Role berhasil diperbarui.');
  }

  /**
   * Hapus role.
   */
  public function delete($id = null)
  {
    $role = $this->roleModel->find($id);

    if (! $role) {
      return redirect()->to('/admin/role')->with('error', 'Role tidak ditemukan.');
    }

    $this->roleModel->delete($id);

    return redirect()->to('/admin/role')->with('success', 'Role berhasil dihapus.');
  }
}
