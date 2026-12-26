<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArmadaApiController;
use App\Http\Controllers\Api\DriverApiController;
use App\Http\Controllers\Api\PaketApiController;
use App\Http\Controllers\Api\RentalApiController;
use App\Http\Controllers\Api\JenisLayananApiController;
use App\Http\Controllers\Api\MitraPerawatanApiController;
use App\Http\Controllers\Api\LokasiApiController;
use App\Http\Controllers\Api\KontakApiController;
use App\Http\Controllers\Api\UserApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function () {
    Route::apiResource('armada', ArmadaApiController::class);
    Route::apiResource('driver', DriverApiController::class);
    Route::apiResource('paket', PaketApiController::class);
    Route::apiResource('rental', RentalApiController::class);
    Route::apiResource('jenis-layanan', JenisLayananApiController::class);
    Route::apiResource('mitra-perawatan', MitraPerawatanApiController::class);
    Route::apiResource('lokasi', LokasiApiController::class);
    Route::apiResource('kontak', KontakApiController::class);
    Route::apiResource('users', UserApiController::class);
});

Route::post('login', [UserApiController::class, 'login']);