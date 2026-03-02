<?php

use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\WebConsultationController;
use App\Http\Controllers\WebForumController;
use Illuminate\Support\Facades\Route;

// ── Auth ─────────────────────────────────────────────────────
Route::get('/',       [WebAuthController::class, 'showLogin'])->name('login');
Route::get('/login',  [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('login.post');
Route::post('/register', [WebAuthController::class, 'register'])->name('register');
Route::post('/logout',   [WebAuthController::class, 'logout'])->name('logout');

// ── Admin ─────────────────────────────────────────────────────
Route::middleware('web.admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',     [WebConsultationController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/consultations', [WebConsultationController::class, 'adminIndex'])->name('consultations');
    Route::post('/consultations/{id}/answer', [WebConsultationController::class, 'answer'])->name('consultations.answer');
    Route::delete('/consultations/{id}',      [WebConsultationController::class, 'destroy'])->name('consultations.destroy');

    Route::get('/forum',              [WebForumController::class, 'adminIndex'])->name('forum');
    Route::get('/forum/view',         [WebForumController::class, 'adminView'])->name('forum.view');
    Route::post('/forum/{id}/answer', [WebForumController::class, 'answer'])->name('forum.answer');
    Route::delete('/forum/{id}',      [WebForumController::class, 'destroy'])->name('forum.destroy');
    Route::delete('/comments/{id}',   [WebForumController::class, 'destroyComment'])->name('comments.destroy');
});

// ── User ──────────────────────────────────────────────────────
Route::middleware('web.auth')->name('user.')->group(function () {
    Route::get('/consultation',  [WebConsultationController::class, 'userIndex'])->name('consultation');
    Route::post('/consultation', [WebConsultationController::class, 'store'])->name('consultation.store');
    Route::get('/history',       [WebConsultationController::class, 'history'])->name('history');

    Route::get('/forum',                    [WebForumController::class, 'userIndex'])->name('forum');
    Route::post('/forum',                   [WebForumController::class, 'store'])->name('forum.store');
    Route::post('/forum/{id}/comments',     [WebForumController::class, 'storeComment'])->name('forum.comment');
    Route::delete('/forum/comments/{id}',   [WebForumController::class, 'destroyOwnComment'])->name('forum.comment.destroy');
});

// ── Lupa Password ──────────────────────────────────────────────────────
Route::get('/forgot-password',          [WebAuthController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password',         [WebAuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}',   [WebAuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password',          [WebAuthController::class, 'resetPassword'])->name('password.update');

// ── excell ──────────────────────────────────────────────────────
Route::get('/export',  [WebConsultationController::class, 'exportForm'])->name('admin.export');
Route::post('/export', [WebConsultationController::class, 'export'])->name('admin.export.download');