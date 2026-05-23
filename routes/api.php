<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

// ── Public API Routes ─────────────────────────────────

Route::prefix('v1')->name('api.v1.')->group(function () {

    // Search donors
    Route::get('/donors/search', [ApiController::class, 'searchDonors'])->name('donors.search');

    // Blood stock
    Route::get('/blood-stock', [ApiController::class, 'bloodStock'])->name('bloodStock');

    // Heatmap data
    Route::get('/heatmap', [ApiController::class, 'heatmapData'])->name('heatmap');

    // QR code lookup
    Route::get('/qr/{code}', [ApiController::class, 'qrLookup'])->name('qr.lookup');

    // Chatbot
    Route::post('/chatbot', [ApiController::class, 'chatbot'])->name('chatbot');

    // Leaderboard
    Route::get('/leaderboard', [ApiController::class, 'leaderboard'])->name('leaderboard');

    // ── Authenticated API Routes ──────────────────────

    Route::middleware('auth:sanctum')->group(function () {
        // Emergency request
        Route::post('/emergency', [ApiController::class, 'emergencyRequest'])
            ->name('emergency')
            ->middleware('throttle:5,1'); // Rate limit: 5 per minute
    });
});
