<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/produk', [PageController::class, 'products'])->name('products');
Route::get('/produk/{product:slug}', [PageController::class, 'product'])->name('product');
Route::get('/artikel', [PageController::class, 'articles'])->name('articles');
Route::get('/artikel/{article:slug}', [PageController::class, 'article'])->name('article');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

// Autentikasi manual
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman admin, dilindungi middleware
Route::middleware(AdminAuth::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('artikel', ArticleController::class)->except('show')
        ->parameters(['artikel' => 'article'])->names('articles');
    Route::resource('produk', ProductController::class)->except('show')
        ->parameters(['produk' => 'product'])->names('products');
    Route::resource('galeri', GalleryController::class)->except('show')
        ->parameters(['galeri' => 'gallery'])->names('galleries');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
});
