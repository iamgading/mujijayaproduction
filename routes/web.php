<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Products
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');

// Blog
Route::get('/artikel', [PageController::class, 'blog'])->name('blog');
Route::get('/artikel/{slug}', [PageController::class, 'blogDetail'])->name('blog.show');

// Reseller / Partners


// FAQ
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// About
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');

// Contact
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Fallback to login
Route::redirect('/admin', '/admin/login');

// Admin Panel (Protected)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Categories CRUD
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Products CRUD
    Route::resource('products', AdminProductController::class)->except('show');
    Route::patch('/products/{product}/toggle-featured', [AdminProductController::class, 'toggleFeatured'])->name('products.toggle-featured');

    // Articles CRUD
    Route::resource('articles', \App\Http\Controllers\Admin\ArticleController::class)->except('show');
});

