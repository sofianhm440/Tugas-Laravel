<?php

use Illuminate\Support\Facades\Route;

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