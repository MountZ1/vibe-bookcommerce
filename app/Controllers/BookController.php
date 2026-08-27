<?php

namespace App\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class BookController extends ResourcePresenter
{
  protected Book $book;
  protected Category $categoryModel;
  protected Author $authorModel;
  protected Publisher $publisherModel;

  protected int $cacheTtl = 3600;
  protected string $uploadPath = WRITEPATH . 'uploads/books';
  protected string $publicPath = 'uploads/books';

  public function __construct()
  {
    $this->book           = new Book();
    $this->categoryModel  = new Category();
    $this->authorModel    = new Author();
    $this->publisherModel = new Publisher();
  }

  public function index()
  {
    $search      = $this->request->getGet('q');
    $categoryId  = $this->request->getGet('category_id');
    $authorId    = $this->request->getGet('author_id');
    $publisherId = $this->request->getGet('publisher_id');

    $builder = $this->book
      ->select('books.id, books.title, books.slug, books.stock, books.price, categories.name as category_name, authors.name as author_name')
      ->join('categories', 'categories.id = books.category_id', 'left')
      ->join('authors', 'authors.id = books.author_id', 'left')
      ->join('publishers', 'publishers.id = books.publisher_id', 'left');

    if (!empty($search)) {
      $builder->like('books.title', $search);
    }

    if (!empty($categoryId)) {
      $builder->where('books.category_id', $categoryId);
    }

    if (!empty($authorId)) {
      $builder->where('books.author_id', $authorId);
    }

    if (!empty($publisherId)) {
      $builder->where('books.publisher_id', $publisherId);
    }

    $data = [
      'title' => 'Books',
      'books' => $builder->orderBy('books.created_at', 'DESC')->paginate(10),
      'pager' => $this->book->pager,

      'filters' => [
        'q'            => $search,
        'category_id'  => $categoryId,
        'author_id'    => $authorId,
        'publisher_id' => $publisherId,
      ],

      'selectedCategory'  => $categoryId ? $this->categoryModel->find($categoryId) : null,
      'selectedAuthor'    => $authorId ? $this->authorModel->find($authorId) : null,
      'selectedPublisher' => $publisherId ? $this->publisherModel->find($publisherId) : null,
    ];

    return view('admin/books/index', $data);
  }

  public function show($slug = null)
  {
    $book = $this->getBookBySlug($slug);

    if (!$book) {
      throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
    }

    $data = [
      'title'     => 'Detail Buku',
      'book'      => $book,
      'category'  => $this->categoryModel->find($book['category_id']),
      'author'    => $this->authorModel->find($book['author_id']),
      'publisher' => $this->publisherModel->find($book['publisher_id']),
    ];

    return view('admin/books/show', $data);
  }

  public function new()
  {
    $data = [
      'title' => 'Tambah Buku',
    ];

    return view('admin/books/new', $data);
  }

  public function create()
  {
    $validationRules = [
      'image' => [
        'label' => 'Gambar',
        'rules' => 'uploaded[image]|is_image[image]|max_size[image,2048]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
        'errors' => [
          'uploaded' => '{field} wajib diunggah.',
          'is_image' => '{field} harus berupa file gambar.',
          'max_size' => '{field} maksimal 2MB.',
          'mime_in'  => 'Format {field} harus JPG, PNG, atau WEBP.',
        ],
      ],
    ];

    if (!$this->validate($validationRules)) {
      return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $data = $this->request->getPost([
      'title',
      'isbn',
      'category_id',
      'author_id',
      'publisher_id',
      'stock',
      'price',
      'weight',
      'width',
      'length',
      'language',
      'pages',
      'publication_date',
    ]);

    $imageFile = $this->request->getFile('image');
    $newName   = $imageFile->getRandomName();

    if (!is_dir($this->uploadPath)) {
      mkdir($this->uploadPath, 0755, true);
    }

    $imageFile->move($this->uploadPath, $newName);
    $data['image'] = $newName;

    if (!$this->book->insert($data)) {
      @unlink($this->uploadPath . '/' . $newName);
      return redirect()->back()->withInput()->with('errors', $this->book->errors());
    }

    $id   = $this->book->getInsertID();
    $book = $this->book->find($id);

    cache()->save("book_slug_{$book['slug']}", $book, $this->cacheTtl);

    return redirect()->to('/admin/books')->with('success', 'Buku berhasil ditambahkan.');
  }

  public function edit($slug = null)
  {
    $book = $this->getBookBySlug($slug);

    if (!$book) {
      throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
    }

    $data = [
      'title'     => 'Edit Buku',
      'book'      => $book,
      'category'  => $this->categoryModel->find($book['category_id']),
      'author'    => $this->authorModel->find($book['author_id']),
      'publisher' => $this->publisherModel->find($book['publisher_id']),
    ];

    return view('admin/books/edit', $data);
  }

  public function update($slug = null)
  {
    $existing = $this->book->where('slug', $slug)->first();

    if (!$existing) {
      return redirect()->to('/admin/books')->with('errors', ['id' => 'Buku tidak ditemukan.']);
    }

    $id = $existing['id']; // primary key asli, tetap dipakai internal buat update() & rule unique

    $this->book->setValidationRule(
      'isbn',
      "required|string|min_length[10]|max_length[17]|is_unique[books.isbn,id,{$id}]"
    );

    $imageFile = $this->request->getFile('image');
    $isNewImageUploaded = $imageFile && $imageFile->isValid() && !$imageFile->hasMoved();

    if ($isNewImageUploaded) {
      $validationRules = [
        'image' => [
          'label' => 'Gambar',
          'rules' => 'is_image[image]|max_size[image,2048]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
          'errors' => [
            'is_image' => '{field} harus berupa file gambar.',
            'max_size' => '{field} maksimal 2MB.',
            'mime_in'  => 'Format {field} harus JPG, PNG, atau WEBP.',
          ],
        ],
      ];

      if (!$this->validate($validationRules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
      }
    }

    $data = $this->request->getPost([
      'title',
      'isbn',
      'category_id',
      'author_id',
      'publisher_id',
      'stock',
      'price',
      'weight',
      'width',
      'length',
      'language',
      'pages',
      'publication_date',
    ]);

    if ($isNewImageUploaded) {
      $newName = $imageFile->getRandomName();

      if (!is_dir($this->uploadPath)) {
        mkdir($this->uploadPath, 0755, true);
      }

      $imageFile->move($this->uploadPath, $newName);
      $data['image'] = $newName;
    }

    if (!$this->book->update($id, $data)) {
      if ($isNewImageUploaded) {
        @unlink($this->uploadPath . '/' . $data['image']);
      }
      return redirect()->back()->withInput()->with('errors', $this->book->errors());
    }

    if ($isNewImageUploaded && !empty($existing['image'])) {
      @unlink($this->uploadPath . '/' . $existing['image']);
    }

    $updated = $this->book->find($id);

    // slug bisa berubah kalau title berubah — hapus cache slug lama, simpan yang baru
    cache()->delete("book_slug_{$existing['slug']}");
    cache()->save("book_slug_{$updated['slug']}", $updated, $this->cacheTtl);

    return redirect()->to('/admin/books')->with('success', 'Buku berhasil diperbarui.');
  }

  public function remove($slug = null)
  {
    $book = $this->getBookBySlug($slug);

    if (!$book) {
      throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
    }

    return view('admin/books/delete', [
      'title' => 'Hapus Buku',
      'book'  => $book,
    ]);
  }

  public function delete($slug = null)
  {
    $book = $this->book->where('slug', $slug)->first();

    if (!$book) {
      return redirect()->to('/admin/books')->with('errors', ['id' => 'Buku tidak ditemukan.']);
    }

    if (!$this->book->delete($book['id'])) {
      return redirect()->back()->with('errors', ['id' => 'Gagal menghapus buku.']);
    }

    if (!empty($book['image'])) {
      @unlink($this->uploadPath . '/' . $book['image']);
    }

    cache()->delete("book_slug_{$book['slug']}");

    return redirect()->to('/admin/books')->with('success', 'Buku berhasil dihapus.');
  }

  /**
   * Ambil data buku dari cache dulu, fallback ke database kalau belum/expired.
   */
  private function getBookBySlug(?string $slug): ?array
  {
    if ($slug === null) {
      return null;
    }

    $cacheKey = "book_slug_{$slug}";
    $book     = cache($cacheKey);

    if ($book === null) {
      $book = $this->book->where('slug', $slug)->first();

      if ($book) {
        cache()->save($cacheKey, $book, $this->cacheTtl);
      }
    }

    return $book;
  }
}
