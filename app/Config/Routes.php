<?php

use App\Controllers\Api\CityController as ApiCityController;
use App\Controllers\Api\DistrictController as ApiDistrictController;
use App\Controllers\Api\ProvinceController as ApiProvinceController;
use App\Controllers\AuthController;
use App\Controllers\AuthorController;
use App\Controllers\CategoryController;
use App\Controllers\CityController;
use App\Controllers\Commerce\CartController;
use App\Controllers\Commerce\CategoriesController;
use App\Controllers\Commerce\CheckoutController;
use App\Controllers\Commerce\OrderController;
use App\Controllers\Commerce\ProductsController;
use App\Controllers\Commerce\ProfileController;
use App\Controllers\Commerce\ProfileGeographyController as CommerceProfileGeographyController;
use App\Controllers\DistrictController;
use App\Controllers\Home;
use App\Controllers\ProvinceController;
use App\Controllers\PublisherController;
use App\Controllers\PurchaseController;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

//publik route
$routes->get('/', [ProductsController::class, 'index']);
$routes->get('categories', [CategoriesController::class, 'index']);
$routes->get('books/(:segment)', [ProductsController::class, 'show']);
$routes->get('books/category/(:segment)', [ProductsController::class, 'byCategory']);
$routes->get('uploads/(:segment)/(:segment)', 'FileController::show/$1/$2');

// Auth - pakai guest filter supaya user yg sudah login tidak bisa buka lagi
$routes->get('login', [AuthController::class, 'login'], ['filter' => 'guest']);
$routes->post('login', [AuthController::class, 'authenticate']);
$routes->get('register', [AuthController::class, 'register'], ['filter' => 'guest']);
$routes->post('register', [AuthController::class, 'makeUser']);
$routes->get('logout', [AuthController::class, 'logout']);

//user-login (butuh login, siapapun rolenya)
$routes->group("", ['filter' => 'auth'], function ($routes) {
  $routes->group("cart", function ($r) {
    $r->get('', [CartController::class, 'index']);
    $r->post('add', [CartController::class, 'add']);
    $r->post('update', [CartController::class, 'update']);
    $r->post('remove', [CartController::class, 'remove']);
  });

  // Profile
  $routes->get('profile', [ProfileController::class, 'edit']);
  $routes->post('profile', [ProfileController::class, 'update']);

  // API wilayah
  $routes->group('profile/geography', function ($routes) {
    $routes->get('cities', [CommerceProfileGeographyController::class, 'cities']);
    $routes->get('districts', [CommerceProfileGeographyController::class, 'districts']);
  });

  $routes->group("checkout", function ($r) {
    $r->post('', [CheckoutController::class, 'store']);          // dari cart (AJAX) -> simpan pilihan item ke session
    $r->get('', [CheckoutController::class, 'index']);            // halaman review checkout
    $r->post('process', [CheckoutController::class, 'process']);  // submit buat purchase
  });

  $routes->group('orders', function ($r) {
    $r->get('/', [OrderController::class, 'index']);
    $r->get('(:num)', [OrderController::class, 'show/$1']);
  });
});

//only admin (butuh login DAN role bukan buyer)
$routes->group("admin", ['filter' => 'admin'], static function ($routes) {
  $routes->resource('role', [
    'controller' => 'RoleController',
    'except'     => 'new, edit, show',
  ]);
  $routes->resource('users', [
    'controller' => 'UserController',
    'except'     => 'new, edit, show',
  ]);
  $routes->resource('categories', [
    'controller' => 'CategoryController',
    'except'     => 'new, edit, show',
  ]);
  $routes->resource('authors', [
    'controller' => 'AuthorController',
    'except'     => 'new, edit, show',
  ]);
  $routes->resource('publisher', [
    'controller' => 'PublisherController',
    'except'     => 'new, edit, show',
  ]);
  $routes->resource('books', [
    'controller' => 'BookController'
  ]);
  $routes->resource('ekspeditions', [
    'controller' => 'EkspeditionController',
    'except'     => 'new, edit, show',
  ]);
  $routes->group('provinces', function ($routes) {
    $routes->get('/', [ProvinceController::class, 'index']);
    $routes->post('sync', [ProvinceController::class, 'sync']);
  });
  $routes->group('cities', function ($routes) {
    $routes->get('/', [CityController::class, 'index']);
    $routes->post('sync', [CityController::class, 'sync']);
  });
  $routes->group('districts', function ($routes) {
    $routes->get('/', [DistrictController::class, 'index']);
    $routes->post('sync', [DistrictController::class, 'sync']);
  });
  $routes->group('purchases', function ($routes) {
    $routes->get('/', [PurchaseController::class, 'index']);
    $routes->get('(:num)', [PurchaseController::class, 'show/$1']);
    $routes->post('(:num)/status', [PurchaseController::class, 'updateStatus/$1']);
  });
});

//api
$routes->group("api", static function ($routes) {
  $routes->group("common", static function ($routes) {
    $routes->get("categories", [CategoryController::class, 'apiList']);
    $routes->get("authors", [AuthorController::class, 'apiList']);
    $routes->get("publishers", [PublisherController::class, 'apiList']);
    $routes->get("provinces", [ApiProvinceController::class, 'apiList']);
    $routes->get("cities", [ApiCityController::class, 'apiList']);
    $routes->get("districts", [ApiDistrictController::class, 'apiList']);
  });
});
