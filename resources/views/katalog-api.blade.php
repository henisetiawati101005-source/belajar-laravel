
<?php

use Illuminate\Support\Facades\Route;

// Halaman Web Client Mahasiswa
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

// Halaman Web Client Katalog Buku
Route::get('/perpus/katalog-api', function () {
    return view('katalog-api');
});
