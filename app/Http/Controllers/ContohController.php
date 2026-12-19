<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContohController extends Controller
{
    public function index()
    {
        $title="Ini adalah beberapa title untuk Blade";
        $products=["Samsung", "Apple", "Oppo", "Asus"];
        $footer="Jadi ini adalah beberapa contoh produk kita yang di tampilkan untuk halaman Blade";
        $closing="Sekian Terimakasih Untuk Para Tamu Undangan";
        return view ('contoh', compact('products', 'title', 'footer', 'closing'));
    }

    public function coba()
    {
        $title = 'Coba controller Blade';
        $ifLogin = true;
        return view('coba', compact('title', 'ifLogin'));
    }
}
