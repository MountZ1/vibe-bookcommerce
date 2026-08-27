<?php

namespace App\Controllers;

use App\Models\Publisher;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class PublisherController extends ResourcePresenter
{
  protected Publisher $publisher;

  public function __construct()
  {
    $this->publisher = new Publisher();
  }
  /**
   * Present a view of resource objects.
   *
   * @return ResponseInterface
   */
  public function index()
  {
    $data = [
      "title" => 'Publisher',
      'publishers' => $this->publisher->select('id, name, slug')->orderBy('created_at', 'DESC')->paginate(10),
      'pager' => $this->publisher->pager
    ];

    return view('admin/publishers/index', $data);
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
    //
  }

  /**
   * Present a view to present a new single resource object.
   *
   * @return ResponseInterface
   */
  public function new()
  {
    //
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

    if (!$this->publisher->insert($data)) {
      return redirect()->back()->withInput()->with('errors', $this->publisher->errors());
    }

    return redirect()->to('/admin/publisher')->with('success', 'Success create new publisher');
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
    //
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

    if (!$this->publisher->update($id, $data)) {
      return redirect()->back()->withInput()->with('errors', $this->publisher->errors());
    }

    return redirect()->to('/admin/publisher')->with('success', 'Success edit data publisher');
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
    //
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
    if (!$this->publisher->delete($id)) {

      return redirect()->back()->withInput()->with('errors', $this->publisher->errors());
    }

    return redirect()->to('/admin/publisher')->with('success', 'Success delete publisher data');
  }

  public function apiList()
  {
    $keyword = $this->request->getGet('q');

    $query = $this->publisher->select('id, name')
      ->orderBy('name', 'ASC');

    if (!empty($keyword)) {
      $query->like('name', $keyword);
    }

    $categories = $query->findAll(10);

    return $this->response->setJSON($categories);
  }
}
