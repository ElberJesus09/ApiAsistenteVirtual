<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\SetupController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/setup', [SetupController::class, 'create'])->name('setup');
Route::post('/setup', [SetupController::class, 'store'])->name('setup.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->middleware('permission:knowledge.view')
        ->name('dashboard');

    Route::post('/documents', [DocumentController::class, 'store'])
        ->middleware('permission:knowledge.ingest')
        ->name('documents.store');

    Route::post('/ask', [ChatController::class, 'ask'])
        ->middleware('permission:knowledge.ask')
        ->name('chat.ask');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
