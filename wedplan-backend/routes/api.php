<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeddingController;

// Route bawaan user
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// --- ROUTE WEDPLAN KITA ---
// ... route yang lama biarkan ...
Route::post('/weddings/{id}/guests', [WeddingController::class, 'addGuest']); 

// --- TAMBAHAN BARU ---
use App\Http\Controllers\ClientController;
Route::get('/clients', [ClientController::class, 'index']);
Route::post('/clients', [ClientController::class, 'store']);
Route::put('/weddings/{id}', [WeddingController::class, 'update']); // <-- Tambahkan baris ini
Route::delete('/weddings/{id}', [WeddingController::class, 'destroy']);         // Hapus Wedding
Route::patch('/guests/{id}', [WeddingController::class, 'updateGuestStatus']);  // Update Status Tamu
Route::delete('/guests/{id}', [WeddingController::class, 'deleteGuest']);       // Hapus Tamu
Route::get('/weddings', [WeddingController::class, 'index']);        // <-- TAMBAHKAN INI (Buat List Semua)
Route::post('/weddings', [WeddingController::class, 'store']);       // Bikin Wedding
Route::get('/weddings/{id}', [WeddingController::class, 'show']);    // Lihat Detail Wedding
Route::post('/weddings/{id}/guests', [WeddingController::class, 'addGuest']); // Tambah Tamu