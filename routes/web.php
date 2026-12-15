<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\JenisLayananController;
use App\Http\Controllers\MitraPerawatanController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\KontakController;
use App\Models\AkunRental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/simpan-akun', [DashboardController::class, 'simpanAkun']);
Route::get('/hapus/{id}', [DashboardController::class, 'hapusAkun']);


Route::middleware('auth')->group(function () {
    Route::resource('jenis-layanan', JenisLayananController::class)->except(['create', 'show', 'edit']);
});
Route::middleware('auth')->group(function () {
    Route::resource('jenis-layanan', JenisLayananController::class)->except(['create', 'show', 'edit']);
    Route::resource('mitra-perawatan', MitraPerawatanController::class)->except(['create', 'show', 'edit']);
});
Route::middleware('auth')->group(function () {
    Route::resource('jenis-layanan', JenisLayananController::class)->except(['create', 'show', 'edit']);
    Route::resource('mitra-perawatan', MitraPerawatanController::class)->except(['create', 'show', 'edit']);
    Route::resource('lokasi', LokasiController::class)->except(['create', 'show', 'edit']);
});
Route::middleware('auth')->group(function () {
    Route::resource('jenis-layanan', JenisLayananController::class)->except(['create', 'show', 'edit']);
    Route::resource('mitra-perawatan', MitraPerawatanController::class)->except(['create', 'show', 'edit']);
    Route::resource('lokasi', LokasiController::class)->except(['create', 'show', 'edit']);
    Route::resource('kontak', KontakController::class)->except(['create', 'show', 'edit']);
});


Route::resource('armada', ArmadaController::class);
Route::resource('paket', PaketController::class);
Route::resource('drivers', DriverController::class);
Route::middleware('auth')->group(function () {
    Route::resource('jenis-layanan', JenisLayananController::class)->except(['create', 'show', 'edit']);
});

Route::get('/login', function (Request $request) {
    $akun = $request->has('id') ? AkunRental::find($request->id) : null;
    return view('auth.login-pelanggan', compact('akun'));
})->name('login');


Route::get('/login-owner', fn() => view('auth.login'));


Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
})->name('login.proses');


Route::get('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

 Route::get('/api/armada', function () { 
    return \App\Models\Armada::all(); 
});