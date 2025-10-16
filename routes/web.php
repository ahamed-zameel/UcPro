<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product-list', [ProductController::class, 'home']);

Route::get('/index', [ProductController::class, 'home'])->name('index');
Route::match(['get', 'post'], '/product/add', [ProductController::class, 'productadd'])->name('product.add');

Route::get('/product-add', [ProductController::class, 'productadd'])->name('products.add');
Route::get('/product-edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
Route::put('/products-update/{id}', [ProductController::class, 'update'])->name('product.update');
Route::delete('/products-delete/{id}', [ProductController::class, 'destroy'])->name('product.delete');

Route::get('/register', [ProductController::class, 'showRegister'])->name('register');
Route::post('/register', [ProductController::class, 'register']);

Route::get('/login', [ProductController::class, 'showLogin'])->name('login');
Route::post('/login', [ProductController::class, 'login']);

Route::post('/logout', [ProductController::class, 'logout'])->name('logout');


Route::get('/product-trash', [ProductController::class, 'trash'])->name('product.trash');
Route::post('/product-restore/{id}', [ProductController::class, 'restore'])->name('product.restore');
Route::delete('/product-force-delete/{id}', [ProductController::class, 'forceDelete'])->name('product.forceDelete');