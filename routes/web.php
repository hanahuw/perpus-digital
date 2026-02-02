<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/* Halaman Statis */
Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});


/* CRUD Buku */
Route::resource('books', BookController::class);


/* Dashboard versi kamu sendiri (kalau perlu) */
Route::get('/dashboard', function () {
    return view('dashboard');
});


/* HAPUS baris ini, karena inilah yang merusak semuanya */
// require __DIR__.'/auth.php';
