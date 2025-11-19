<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\registerController;

Route::post('/register', [registerController::class, 'register']);
Route::get('/showRegister', [registerController::class, 'showRegistration']);

use App\Http\Controllers\KosController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/show', [KosController::class, 'index']);
    Route::get('/show/{id}', [KosController::class, 'show']);
    Route::post('/add', [KosController::class, 'store']);
    Route::put('/edit/{id}', [KosController::class, 'update']); // UPDATE kos
    Route::delete('/del/{id}', [KosController::class, 'destroy']);
});


use App\Http\Controllers\KosImageController;

Route::middleware('auth:sanctum')->group(function () {
    // Menampilkan semua gambar untuk kos tertentu
    Route::get('/showfoto/{kos_id}', [KosImageController::class, 'index']);
    // Upload gambar kos
    Route::post('/addfoto', [KosImageController::class, 'store']);
    // Hapus gambar kos
    Route::delete('/delfoto/{id}', [KosImageController::class, 'destroy']); // Hapus foto
});

use App\Http\Controllers\KosFacilityController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/addfacility', [KosFacilityController::class, 'store']);
    Route::delete('/delfacility/{id}', [KosFacilityController::class, 'delete']);
    Route::put('/editfacility/{id}', [KosFacilityController::class, 'updateFacility']);
    Route::get('/showfacility/{id}', [KosFacilityController::class, 'show']);
    Route::get('/showfacility', [KosFacilityController::class, 'showall']);
});


// CRUD utama untuk Review
use App\Http\Controllers\ReviewController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/reviews', [ReviewController::class, 'index']);          // GET semua review
    Route::get('/reviews/{id}', [ReviewController::class, 'show']);      // GET review by ID
    Route::post('/reviews', [ReviewController::class, 'store']);         // POST buat review baru
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);    // PUT update review
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']); // DELETE review

    // Endpoint tambahan
    Route::get('/reviews/user/{userId}', [ReviewController::class, 'reviewsByUser']); // review by user
    Route::get('/reviews/kos/{kosId}', [ReviewController::class, 'reviewsForKos']);   // review by kos
    Route::get('/reviews/kos/{kosId}/latest', [ReviewController::class, 'latestReview']); // review terbaru

    Route::put('/reviews/{id}/reply', [ReviewController::class, 'reply']);
});



use App\Http\Controllers\BooksController;

Route::middleware('auth:sanctum')->group(function () {
    // CRUD booking kos
    Route::get('/bookings', [BooksController::class, 'index']);
    Route::post('/bookings', [BooksController::class, 'store']);
    Route::get('/bookings/{id}', [BooksController::class, 'show']);
    Route::put('/bookings/{id}', [BooksController::class, 'update']);
    Route::delete('/bookings/{id}', [BooksController::class, 'destroy']);
    Route::put('/bookings/{id}/status', [BooksController::class, 'updateStatus']);

    Route::get('/owner/{owner_id}/booking-history', [BooksController::class, 'ownerHistory']);
});

// use App\Http\Controllers\PembayaranController;
// Route::middleware('auth:sanctum')->group(function () {
//     Route::post('/pembayaran', [PembayaranController::class, 'addP']);
//     Route::get('/pembayaran', [PembayaranController::class, 'getAllP']);
//     Route::get('/pembayaran/{id}', [PembayaranController::class, 'getByIdP']);
//     Route::delete('/pembayaran/{id}', [PembayaranController::class, 'deleteP']);
// });

use App\Http\Controllers\LoginController;

Route::post('/login', [LoginController::class, 'login']);



// routes/api.php
Route::get('/test', function () {
    return response()->json(['message' => 'route works']);
});
