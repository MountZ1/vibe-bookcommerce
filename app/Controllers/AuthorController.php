<?php

namespace App\Controllers;

use App\Models\Author;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class AuthorController extends ResourcePresenter
{
  protected Author $author;
  public function __construct()
  {
    $this->author = new Author();
  }
  /**
   * Present a view of resource objects.
   *
   * @return ResponseInterface
   */
  public function index()
  {
    $data = [
      'title' => 'Author',
      'authors' => $this->author->select('id, name')->orderBy('created_at', 'DESC')->paginate(10),
      'pager' => $this->author->pager
    ];

    return view('admin/authors/index', $data);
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
      'name' => $this->request->getpost('name')
    ];

    if (!$this->author->insert($data)) {
      return redirect()->back()->withinput()->with('errors', $this->author->errors());
    }

    return redirect()->to('/admin/authors')->with('success', 'author berhasil ditambahkan.');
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
      'name' => $this->request->getpost('name')
    ];

    if (!$this->author->update($id, $data)) {
      return redirect()->back()->withinput()->with('errors', $this->author->errors());
    }

    return redirect()->to('/admin/authors')->with('success', 'author berhasil diedit');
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
    if (!$this->author->delete($id)) {
      return redirect()->back()->with('errors', $this->author->errors());
    }

    return redirect()->to('/admin/authors')->with('success', 'Author berhasil dihapus');
  }

  public function apiList()
  {
    $q = $this->request->getGet('q', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $query = $this->author->select('id, name')->orderBy('name', 'DESC');

    if (!empty($q)) {
      $query->like('name', $q);
    }

    $authors = $query->findAll(10);

    return $this->response->setJSON($authors);
  }
}
