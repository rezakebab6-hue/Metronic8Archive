<?php
// File: routes/api.php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ArchiveController;
use App\Http\Controllers\Api\ArchiveCategoryController;
use App\Http\Controllers\Api\InstansiController;

// -----------------------------------------------
// Auth Routes
// -----------------------------------------------
Route::post('/login',           [AuthController::class, 'login']);
Route::post('/register',        [AuthController::class, 'register']);
Route::post('/verify_token',    [AuthController::class, 'verifyToken']);
Route::post('/logout',          [AuthController::class, 'logout']);
Route::post('/profile/update',  [AuthController::class, 'updateProfile']);
Route::post('/profile/avatar',  [AuthController::class, 'uploadAvatar']);
Route::post('/admin/login',     [AuthController::class, 'adminLogin']);

// -----------------------------------------------
// Instansi Routes
// GET    /api/instansis              → index   (public, untuk dropdown register)
// GET    /api/instansis/all          → all     (super admin)
// POST   /api/instansis              → store   (super admin)
// POST   /api/instansis/{id}         → update  (super admin)
// DELETE /api/instansis/{id}         → destroy (super admin)
// POST   /api/instansis/kirim-surat  → kirim surat ke instansi lain
// -----------------------------------------------
Route::get('/instansis',                  [InstansiController::class, 'index']);
Route::get('/instansis/all',              [InstansiController::class, 'all']);
Route::post('/instansis',                 [InstansiController::class, 'store']);
Route::post('/instansis/kirim-surat',     [InstansiController::class, 'kirimSurat']);
Route::post('/instansis/{id}',            [InstansiController::class, 'update']);
Route::delete('/instansis/{id}',          [InstansiController::class, 'destroy']);

// -----------------------------------------------
// Archive Category Routes
// -----------------------------------------------
Route::prefix('archive')->group(function () {
    Route::get('/categories',         [ArchiveCategoryController::class, 'index']);
    Route::post('/categories',        [ArchiveCategoryController::class, 'store']);
    Route::put('/categories/{id}',    [ArchiveCategoryController::class, 'update']);
    Route::delete('/categories/{id}', [ArchiveCategoryController::class, 'destroy']);
});

// -----------------------------------------------
// Archive Routes
// -----------------------------------------------
Route::get('/archives',                  [ArchiveController::class, 'index']);
Route::get('/archives/{id}',             [ArchiveController::class, 'show']);
Route::post('/archives',                 [ArchiveController::class, 'store']);
Route::post('/archives/{id}',            [ArchiveController::class, 'update']);
Route::delete('/archives/{id}',          [ArchiveController::class, 'destroy']);
Route::get('/archives/{id}/download',    [ArchiveController::class, 'download']);