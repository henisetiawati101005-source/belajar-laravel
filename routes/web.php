<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\MataKuliahController; 
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LaporanController; 
use App\Http\Controllers\KeamananController;

Route::get('/lab-keamanan', [KeamananController::class, 'index']);
Route::post('/lab-keamanan/komentar', [KeamananController::class, 'simpanKomentar']);

Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

Route::get('/', function () {
    return view('welcome');
});

// REGISTER - INI YANG TADI KURANG
Route::get('/register', function () {
    return view('auth_register'); 
});

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role' => 'required|in:mahasiswa,admin',
    ]);

    $user= User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    Auth::login($user);

    return redirect('/dashboard')->with('success', 'Akun berhasil dibuat!');
});

Route::get('/dashboard', function () {
    return view('auth_dashboard'); 
});

Route::get('/login', function () {
    return "Halaman login belum dibuat";
});

Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});
