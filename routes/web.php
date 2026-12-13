<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContohController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return 'Ini halaman utama';
});

Route::get('/products', function() {
    return 'Ini halaman produk';
});

Route::get('/cart', function() {
    return 'Ini halaman cart';
});

Route::get('checkout', function() {
    return 'Ini halaman checkout';
});

Route::get('/contoh', [ContohController::class, 'index']);
Route::resource('products-resource', ProductController::class);