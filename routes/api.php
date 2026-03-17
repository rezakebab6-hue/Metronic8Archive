<?php
// File: routes/api.php
// Tambahkan import controller baru di bagian atas

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ArchiveController;
use App\Http\Controllers\Api\ArchiveCategoryController;

// -----------------------------------------------
// Auth Routes (tidak berubah)
// -----------------------------------------------
Route::post('/login',           [AuthController::class, 'login']);
Route::post('/register',        [AuthController::class, 'register']);
Route::post('/verify_token',    [AuthController::class, 'verifyToken']);
Route::post('/logout',          [AuthController::class, 'logout']);
Route::post('/profile/update',  [AuthController::class, 'updateProfile']);
Route::post('/profile/avatar',  [AuthController::class, 'uploadAvatar']);
Route::post('/admin/login',     [AuthController::class, 'adminLogin']);

// -----------------------------------------------
// Archive Category Routes
// GET    /api/archive/categories         → index   (admin & user)
// POST   /api/archive/categories         → store   (admin only)
// PUT    /api/archive/categories/{id}    → update  (admin only)
// DELETE /api/archive/categories/{id}    → destroy (admin only)
// -----------------------------------------------
Route::prefix('archive')->group(function () {
    Route::get('/categories',        [ArchiveCategoryController::class, 'index']);
    Route::post('/categories',       [ArchiveCategoryController::class, 'store']);
    Route::put('/categories/{id}',   [ArchiveCategoryController::class, 'update']);
    Route::delete('/categories/{id}',[ArchiveCategoryController::class, 'destroy']);
});

// -----------------------------------------------
// Archive Routes
// GET    /api/archives              → index    (admin & user, dengan filter & search)
// GET    /api/archives/{id}         → show     (admin & user)
// POST   /api/archives              → store    (admin & user, upload file)
// POST   /api/archives/{id}         → update   (admin semua, user milik sendiri)
// DELETE /api/archives/{id}         → destroy  (admin semua, user milik sendiri)
// GET    /api/archives/{id}/download → download file
// -----------------------------------------------
Route::get('/archives',                [ArchiveController::class, 'index']);
Route::get('/archives/{id}',           [ArchiveController::class, 'show']);
Route::post('/archives',               [ArchiveController::class, 'store']);
Route::post('/archives/{id}',          [ArchiveController::class, 'update']);   // POST dengan _method override
Route::delete('/archives/{id}',        [ArchiveController::class, 'destroy']);
Route::get('/archives/{id}/download',  [ArchiveController::class, 'download']);