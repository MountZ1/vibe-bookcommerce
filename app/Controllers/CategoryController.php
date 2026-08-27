<?php

namespace App\Controllers;

use App\Models\Category;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class CategoryController extends ResourcePresenter
{
  protected Category $category;

  public function __construct()
  {
    $this->category = new Category();
  }
  /**
   * Present a view of resource objects.
   *
   * @return ResponseInterface
   */
  public function index()
  {
    $data = [
      'title' => 'Category',
      'categories' => $this->category
        ->select('categories.id, categories.name, categories.slug')
        ->orderBy('categories.created_at', 'DESC')
        ->paginate(10),
      'pager' => $this->category->pager
    ];

    return view('admin/categories/index', $data);
  }

  /**
   * Process the creation/insertion of a new resource object.
   * This should be a POST.
   *
   * @return ResponseInterface
   */
  public function create()
  {
    $data = [
      'name' => $this->request->getPost('name')
    ];

    if (!$this->category->insert($data)) {
      return redirect()->back()->withInput()->with('errors', $this->category->errors());
    }

    return redirect()->to('/admin/categories')->with('success', 'Category berhasil ditambahkan.');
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
    $data = [
      'name' => $this->request->getPost('name')
    ];

    if (!$this->category->update($id, $data)) {
      return redirect()->back()->withInput()->with('errors', $this->category->errors());
    }

    return redirect()->to('/admin/categories')->with('success', 'Category berhasil diupdate.');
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
    if ($this->category->delete($id)) {
      return redirect()->back()->withInput()->with('errors', $this->category->errors());
    }
    return redirect()->to('/admin/categories')->with('success', 'Category berhasil dihapus');
  }

  public function apiList()
  {
    $keyword = $this->request->getGet('q');

    $query = $this->category->select('id, name')
      ->orderBy('name', 'ASC');

    if (!empty($keyword)) {
      $query->like('name', $keyword);
    }

    $categories = $query->findAll(10);

    return $this->response->setJSON($categories);
  }
}
