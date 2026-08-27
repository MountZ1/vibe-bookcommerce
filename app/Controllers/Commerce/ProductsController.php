<?php

namespace App\Controllers\Commerce;

use App\Controllers\BaseController;
use App\Models\Book;
use App\Models\Category;
use CodeIgniter\HTTP\ResponseInterface;

class ProductsController extends BaseController
{
  protected Book $book;
  protected Category $category;

  public function __construct()
  {
    $this->book = new Book();
    $this->category = new Category();
  }

  public function index()
  {
    $search = $this->request->getGet('q');

    $builder = $this->book
      ->select('books.id, books.title, books.slug, books.price, books.image, books.stock, authors.name as author_name')
      ->join('authors', 'authors.id = books.author_id', 'left');

    if (!empty($search)) {
      $builder->groupStart()
        ->like('books.title', $search)
        ->orLike('authors.name', $search)
        ->groupEnd();
    }

    $data = [
      'title'  => 'Products',
      'books'  => $builder->orderBy('books.created_at', 'DESC')->paginate(12),
      'pager'  => $this->book->pager,
      'search' => $search,
    ];

    return view('commerce/products/index', $data);
  }

  public function show($slug = null)
  {
    $book = $this->getBookBySlug($slug);

    if (!$book) {
      throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
    }

    $data = [
      'title' => $book['title'],
      'book'  => $book,
    ];

    return view('commerce/products/show', $data);
  }

  private function getBookBySlug(string $slug): ?array
  {
    $cacheKey = "book_slug_{$slug}";
    $book     = cache($cacheKey); // cek cache dulu

    if ($book === null) {
      // fallback ke database
      $book = $this->book
        ->select('books.*, categories.name as category_name, categories.id as category_id, authors.name as author_name, publishers.name as publisher_name')
        ->join('categories', 'categories.id = books.category_id', 'left')
        ->join('authors', 'authors.id = books.author_id', 'left')
        ->join('publishers', 'publishers.id = books.publisher_id', 'left')
        ->where('books.slug', $slug)
        ->first();

      if ($book) {
        cache()->save($cacheKey, $book, 3600);
      }
    }

    return $book;
  }

  public function byCategory(string $slug)
  {
    $builder = $this->book
      ->select('books.id, books.title, books.slug, books.price, books.image, books.stock, authors.name as author_name')
      ->join('authors', 'authors.id = books.author_id', 'left')
      ->join('categories', 'categories.id = books.category_id', 'inner')
      ->where('categories.slug', $slug);

    if (!empty($search)) {
      $builder->groupStart()
        ->like('books.title', $search)
        ->orLike('authors.name', $search)
        ->groupEnd();
    }

    $data = [
      'title'  => 'Products',
      'books'  => $builder->orderBy('books.created_at', 'DESC')->paginate(12),
      'pager'  => $this->book->pager
    ];

    return view('commerce/products/index', $data);
  }
}
