<?php

namespace App\Controllers;

use App\Models\Ekspedition;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class EkspeditionController extends ResourcePresenter
{
  protected Ekspedition $ekspedition;
  protected int $cacheTtl = 3600;

  public function __construct()
  {
    $this->ekspedition = new Ekspedition();
  }

  /**
   * Present a view of resource objects.
   *
   * @return ResponseInterface
   */
  public function index()
  {
    $data = [
      'title'        => 'Ekspedisi',
      'ekspeditions' => $this->ekspedition
        ->select('id, name, code, is_active')
        ->orderBy('created_at', 'DESC')
        ->paginate(10),
      'pager' => $this->ekspedition->pager,
    ];

    return view('admin/expeditions/index', $data);
  }

  /**
   * Present a view to present a specific resource object.
   *
   * @param int|string|null $id
   *
   * @return ResponseInterface
   */
  public function show($id = null)
  {
    $ekspedition = $this->getEkspeditionById($id);

    if (!$ekspedition) {
      throw PageNotFoundException::forPageNotFound('Ekspedisi tidak ditemukan.');
    }

    return $this->response->setJSON($ekspedition);
  }

  /**
   * Present a view to present a new single resource object.
   *
   * @return ResponseInterface
   */
  public function new()
  {
    // Tidak dipakai — form tambah ekspedisi menggunakan modal di halaman index.
    return redirect()->to('/admin/ekspeditions');
  }

  /**
   * Process the creation/insertion of a new resource object.
   * This should be a POST.
   *
   * @return ResponseInterface
   */
  public function create()
  {
    $this->ekspedition->setValidationRule(
      'name',
      'required|string|min_length[2]|is_unique[expeditions.name,id]'
    );
    $this->ekspedition->setValidationRule(
      'code',
      'required|string|is_unique[expeditions.code,id]'
    );

    $data = [
      'name'      => $this->request->getPost('name'),
      'code'      => $this->request->getPost('code'),
      'is_active' => $this->request->getPost('is_active') ? 1 : 0,
    ];

    if (!$this->ekspedition->insert($data)) {
      return redirect()->back()->withInput()->with('errors', $this->ekspedition->errors());
    }

    return redirect()->to('/admin/ekspeditions')->with('success', 'Ekspedisi berhasil ditambahkan.');
  }

  /**
   * Present a view to edit the properties of a specific resource object.
   *
   * @param int|string|null $id
   *
   * @return ResponseInterface
   */
  public function edit($id = null)
  {
    // Tidak dipakai — form edit ekspedisi menggunakan modal di halaman index.
    return redirect()->to('/admin/ekspeditions');
  }

  /**
   * Process the updating, full or partial, of a specific resource object.
   * This should be a POST.
   *
   * @param int|string|null $id
   *
   * @return ResponseInterface
   */
  public function update($id = null)
  {
    $existing = $this->ekspedition->find($id);

    if (!$existing) {
      return redirect()->to('/admin/ekspeditions')->with('errors', ['id' => 'Ekspedisi tidak ditemukan.']);
    }

    $this->ekspedition->setValidationRule(
      'name',
      "required|string|min_length[2]|is_unique[expeditions.name,id,{$id}]"
    );
    $this->ekspedition->setValidationRule(
      'code',
      "required|string|is_unique[expeditions.code,id,{$id}]"
    );

    $data = [
      'name'      => $this->request->getPost('name'),
      'code'      => $this->request->getPost('code'),
      'is_active' => $this->request->getPost('is_active') ? 1 : 0,
    ];

    if (!$this->ekspedition->update($id, $data)) {
      return redirect()->back()->withInput()->with('errors', $this->ekspedition->errors());
    }

    return redirect()->to('/admin/ekspeditions')->with('success', 'Ekspedisi berhasil diperbarui.');
  }

  /**
   * Present a view to confirm the deletion of a specific resource object.
   *
   * @param int|string|null $id
   *
   * @return ResponseInterface
   */
  public function remove($id = null)
  {
    // Tidak dipakai — konfirmasi hapus menggunakan modal di halaman index.
    return redirect()->to('/admin/ekspeditions');
  }

  /**
   * Process the deletion of a specific resource object.
   *
   * @param int|string|null $id
   *
   * @return ResponseInterface
   */
  public function delete($id = null)
  {
    $ekspedition = $this->ekspedition->find($id);

    if (!$ekspedition) {
      return redirect()->to('/admin/ekspeditions')->with('errors', ['id' => 'Ekspedisi tidak ditemukan.']);
    }

    if (!$this->ekspedition->delete($id)) {
      return redirect()->back()->with('errors', ['id' => 'Gagal menghapus ekspedisi.']);
    }

    return redirect()->to('/admin/ekspeditions')->with('success', 'Ekspedisi berhasil dihapus.');
  }

  /**
   * Ambil data ekspedisi dari cache, fallback ke database kalau belum/expired.
   */
  private function getEkspeditionById($id): ?array
  {
    if ($id === null) {
      return null;
    }

    return cache()->remember("ekspedition_{$id}", $this->cacheTtl, function () use ($id) {
      return $this->ekspedition->find($id);
    });
  }
}
