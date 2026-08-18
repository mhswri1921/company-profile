<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes (Frontend)
|--------------------------------------------------------------------------
*/

Route::controller(WebsiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profile', 'profile')->name('profile');
    Route::get('/products', 'products')->name('products.index');
    Route::get('/products/{product}', 'productDetail')->name('products.show');
    Route::get('/articles', 'articles')->name('articles.index');
    Route::get('/articles/{article}', 'articleDetail')->name('articles.show');
    Route::get('/gallery', 'gallery')->name('gallery.index');
    Route::get('/contact', 'contact')->name('contact');
    
    // Route untuk submit form kontak
    Route::post('/contact', 'storeContact')->name('contact.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Admin Dashboard)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Profile (Laravel Breeze)
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/user/profile', 'edit')->name('profile.edit');
        Route::patch('/user/profile', 'update')->name('profile.update');
        Route::delete('/user/profile', 'destroy')->name('profile.destroy');
    });

    // Company Profile
    Route::get('/company-profile', [CompanyProfileController::class, 'edit'])->name('company-profile.edit');
    Route::put('/company-profile', [CompanyProfileController::class, 'update'])->name('company-profile.update');

    // Products
    Route::resource('admin/products', ProductController::class)->names([
        'index' => 'admin.products.index',
        'create' => 'admin.products.create',
        'store' => 'admin.products.store',
        'edit' => 'admin.products.edit',
        'update' => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);

    // Articles
    Route::resource('admin/articles', ArticleController::class)->names([
        'index' => 'admin.articles.index',
        'create' => 'admin.articles.create',
        'store' => 'admin.articles.store',
        'edit' => 'admin.articles.edit',
        'update' => 'admin.articles.update',
        'destroy' => 'admin.articles.destroy',
    ]);

    // Galleries
    Route::resource('admin/galleries', GalleryController::class)->names([
        'index' => 'admin.galleries.index',
        'create' => 'admin.galleries.create',
        'store' => 'admin.galleries.store',
        'edit' => 'admin.galleries.edit',
        'update' => 'admin.galleries.update',
        'destroy' => 'admin.galleries.destroy',
    ]);

    // Contacts
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
    
    // ROUTE BALAS PESAN
    Route::post('/contacts/{contact}/reply', [ContactController::class, 'reply'])->name('contacts.reply');

});

require __DIR__ . '/auth.php';