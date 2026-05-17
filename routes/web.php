<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CRLogController;
use App\Http\Controllers\PublicController;  // ← add this

// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Login routes (no auth needed)
Route::get('/login',   [AdminController::class, 'showLogin'])->name('login');
Route::post('/login',  [AdminController::class, 'login']);
Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

// ✅ Public map routes (no auth needed)
Route::get('/map',            [PublicController::class, 'parkMap'])->name('public.map');
Route::get('/map/cr-status',  [PublicController::class, 'crStatus'])->name('public.cr-status');

// Admin protected routes
Route::middleware(['auth:admin', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/dashboard',  [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/cr-monitor', [AdminController::class, 'monitor'])->name('cr.monitor');
    Route::get('/cr-logs',    [AdminController::class, 'logs'])->name('cr.logs');
});