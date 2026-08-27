<?php

namespace App\Controllers\Commerce;

use App\Controllers\BaseController;
use App\Models\Category;
use CodeIgniter\HTTP\ResponseInterface;

class CategoriesController extends BaseController
{
  protected Category $categoryModel;

  public function __construct()
  {
    $this->categoryModel = new Category();
  }

  public function index()
  {
    $data = [
      'title'      => 'Kategori',
      'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
    ];

    return view('commerce/categories/index', $data);
  }
}
