<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubmissionController;

// 1. JALUR UMUM (Bisa diakses siapa saja tanpa token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. JALUR PRIVATE (Harus Login / Punya Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    // User biasa HARUS bisa lihat tugas dan kumpul tugas
    Route::get('/tasks', [TaskController::class, 'index']); 
    Route::post('/submissions', [SubmissionController::class, 'store']); 

    // --- AREA KHUSUS BOS (ADMIN ONLY) ---
    Route::middleware(['is_admin'])->group(function () {
        // Kelola Tugas (Create/Edit/Delete)
        Route::post('/tasks', [TaskController::class, 'store']);
        Route::put('/tasks/{id}', [TaskController::class, 'update']);
        Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

        // Kelola Penilaian
        Route::get('/admin/submissions', [SubmissionController::class, 'allSubmissions']);
        Route::put('/admin/submissions/{id}', [SubmissionController::class, 'updateStatus']);
    });
});