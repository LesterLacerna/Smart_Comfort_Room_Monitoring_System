<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CRLogController;

// ESP sends data here
Route::post('/cr-log',    [CRLogController::class, 'store']);

// API status endpoints
Route::get('/cr-status',  [AdminController::class, 'currentStatus']);
Route::get('/cr-logs',    [AdminController::class, 'logs']);