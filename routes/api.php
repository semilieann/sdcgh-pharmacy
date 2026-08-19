<?php

use App\Http\Controllers\Api\MessengerWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Messenger webhook routes (no auth required for Meta verification)
Route::prefix('messenger')->group(function () {
    // Webhook verification and incoming messages
    Route::get('/webhook', [MessengerWebhookController::class, 'verify']);
    Route::post('/webhook', [MessengerWebhookController::class, 'handle']);

    // Authenticated messenger endpoints
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/send', [MessengerWebhookController::class, 'sendMessage']);
        Route::get('/conversations', [MessengerWebhookController::class, 'getConversations']);
        Route::get('/conversation/{conversationId}', [MessengerWebhookController::class, 'getConversation']);
        Route::post('/conversation/{conversationId}/read', [MessengerWebhookController::class, 'markAsRead']);
        Route::post('/conversation/{conversationId}/close', [MessengerWebhookController::class, 'closeConversation']);
    });
});
