<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TasController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('tas', TasController::class);

// Tambahan menu lain
Route::get('/galeri', function () {
    return view('galeri');
});

Route::get('/kontak', function () {
    return view('kontak');
});