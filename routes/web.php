<?php

use App\Http\Controllers\ContactController;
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

    Route::get('/dashboard', function () {
        return redirect('/admin/messages');
    })->name('dashboard');
});

require __DIR__.'/auth.php';
