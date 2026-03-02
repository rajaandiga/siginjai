<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SIGINJAI API Routes
|--------------------------------------------------------------------------
|
| Public   : tidak butuh token
| auth.jwt : butuh JWT token (semua user yang login)
| admin    : butuh JWT token + role admin
|
*/

// ── Public ───────────────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Forum bisa dilihat tanpa login (read-only)
Route::get('/forum', [ForumController::class, 'index']);
Route::get('/forum/{id}/comments', [CommentController::class, 'index']);

// ── Authenticated (semua user yang sudah login) ───────────────────────────
Route::middleware('auth.jwt')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Konsultasi Privat
    Route::get('/consultations',  [ConsultationController::class, 'index']);
    Route::post('/consultations', [ConsultationController::class, 'store']);

    // Forum — post & komentar butuh login
    Route::post('/forum',                    [ForumController::class, 'store']);
    Route::post('/forum/{id}/comments',      [CommentController::class, 'store']);
    Route::delete('/comments/{id}',          [CommentController::class, 'destroy']);       // pemilik

    // ── Admin only ────────────────────────────────────────────────────────
    Route::middleware('admin')->group(function () {

        // Stats dashboard
        Route::get('/stats', [ConsultationController::class, 'stats']);

        // Konsultasi Privat — admin actions
        Route::post('/consultations/{id}/answer', [ConsultationController::class, 'answer']);
        Route::delete('/consultations/{id}',      [ConsultationController::class, 'destroy']);

        // Forum — admin actions
        Route::post('/forum/{id}/answer',         [ForumController::class, 'answer']);
        Route::delete('/forum/{id}',              [ForumController::class, 'destroy']);

        // Hapus komentar siapapun (admin)
        Route::delete('/comments/{id}/admin',     [CommentController::class, 'adminDestroy']);
    });
});
