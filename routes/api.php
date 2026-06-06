<?php

use App\Http\Controllers\Api\KnowledgeController;
use App\Http\Middleware\EnsureAdminApiToken;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureAdminApiToken::class)->group(function () {
    Route::post('/documents/ingest', [KnowledgeController::class, 'ingest']);
    Route::post('/ask', [KnowledgeController::class, 'ask']);
});
