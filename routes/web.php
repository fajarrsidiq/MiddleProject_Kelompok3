<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/pengguna', function () {
    return view('pengguna');

    Route::get('/produk', function () {
    return view('produk');
});

Route::get('/pesanan', function () {
    return view('pesanan');
});

Route::get('/pengaturan', function () {
    return view('pengaturan');
});
});