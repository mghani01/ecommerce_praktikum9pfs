<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Route Resource untuk Kategori dan Produk (otomatis mencakup index, create, store, show, edit, update, destroy)
Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);