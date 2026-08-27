<?php

use App\Controllers\Api\CityController as ApiCityController;
use App\Controllers\Api\DistrictController as ApiDistrictController;
use App\Controllers\Api\ProvinceController as ApiProvinceController;
use App\Controllers\AuthController;
use App\Controllers\AuthorController;
use App\Controllers\CategoryController;
use App\Controllers\CityController;
use App\Controllers\Commerce\CategoriesController;
use App\Controllers\Commerce\ProductsController;
use App\Controllers\DistrictController;
use App\Controllers\Home;
use App\Controllers\ProvinceController;
use App\Controllers\PublisherController;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

//publik route
$routes->get('/', [ProductsController::class, 'index']);
$routes->get('categories', [CategoriesController::class, 'index']);
$routes->get('books/(:segment)', [ProductsController::class, 'show']);
$routes->get('books/category/(:segment)', [ProductsController::class, 'byCategory']);
$routes->get('uploads/(:segment)/(:segment)', 'FileController::show/$1/$2');

$routes->get('login', [AuthController::class, 'login']);
$routes->post('login', [AuthController::class, 'authenticate']);
$routes->get('register', [AuthController::class, 'register']);
$routes->post('register', [AuthController::class, 'makeUser']);

//only admin
$routes->group("admin", static function ($routes) {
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
  $routes->post('cart/add', 'CartController::add');
});
