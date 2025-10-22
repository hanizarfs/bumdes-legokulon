<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::latest()->take(6)->get();

    return view('welcome', compact('products'));
});
Route::get('/produk', [Controller::class, 'produkAll'])->name('produk.all');

Route::get('/auth/login', [Controller::class, 'showLogin'])->name('login');
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->name('logout');

//route resource for products
// Route::resource('/products', ProductController::class);

// Admin
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Produk
    Route::get('/admin/produk', [ProductController::class, 'index'])->name('produk.index');
    Route::get('/admin/produk/tambah', [ProductController::class, 'create'])->name('produk.create');
    Route::post('/admin/produk', action: [ProductController::class, 'store'])->name('produk.store');
    Route::get('/admin/produk/{product}', [ProductController::class, 'show'])->name('produk.show');
    Route::get('/admin/produk/{product}/edit', [ProductController::class, 'edit'])->name('produk.edit');
    Route::put('/admin/produk/{product}', [ProductController::class, 'update'])->name('produk.update');
    Route::delete('/admin/produk/{product}', [ProductController::class, 'destroy'])->name('produk.destroy');

    Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::get('/admin/profile/edit', [AdminController::class, 'editProfile'])->name('admin.profile.edit');
    Route::put('/admin/profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    // Route::get('/admin/produk/tes', [AdminController::class, 'tes'])->name('admin.produk.tes');

    // Artikel
    Route::get('/admin/artikel', [ArticleController::class, 'index'])->name('artikel.index');
    Route::get('/admin/artikel/tambah', [ArticleController::class, 'create'])->name('artikel.create');
    Route::post('/admin/artikel', [ArticleController::class, 'store'])->name('artikel.store');
    Route::get('/admin/artikel/{article}', [ArticleController::class, 'show'])->name('artikel.show');
    Route::get('/admin/artikel/{article}/edit', [ArticleController::class, 'edit'])->name('artikel.edit');
    Route::put('/admin/artikel/{article}', [ArticleController::class, 'update'])->name('artikel.update');
    Route::delete('/admin/artikel/{article}', [ArticleController::class, 'destroy'])->name('artikel.destroy');
});
