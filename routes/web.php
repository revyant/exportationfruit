<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/products', function () {
    return view('pages.products');
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/messages', [ContactController::class, 'messages'])
        ->name('admin.messages');

    Route::get('/admin/content/home', [AdminContentController::class, 'editHome'])
        ->name('admin.content.home');

    Route::post('/admin/content/home', [AdminContentController::class, 'updateHome'])
        ->name('admin.content.home.update');

    Route::get('/admin/content/about', [AdminContentController::class, 'editAbout'])
        ->name('admin.content.about');

    Route::post('/admin/content/about', [AdminContentController::class, 'updateAbout'])
        ->name('admin.content.about.update');

    Route::get('/admin/content/products', [AdminContentController::class, 'editProducts'])
        ->name('admin.content.products');

    Route::post('/admin/content/products', [AdminContentController::class, 'updateProducts'])
        ->name('admin.content.products.update');

    Route::get('/admin/content/contact', [AdminContentController::class, 'editContact'])
        ->name('admin.content.contact');

    Route::post('/admin/content/contact', [AdminContentController::class, 'updateContact'])
        ->name('admin.content.contact.update');

    Route::get('/dashboard', function () {
        return redirect('/admin/messages');
    })->name('dashboard');
});

require __DIR__.'/auth.php';
