<?php

use App\Http\Controllers\Api\AdminSessionController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DisplayBoardController;
use App\Http\Controllers\Api\GameSessionController;
use App\Http\Controllers\Api\SummaryAnswerController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Public API (ไม่ต้อง Login แต่จำกัด 60 ครั้ง/นาที ต่อ IP)
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/health', function () {
        DB::select('SELECT 1');

        return response()->json([
            'status' => 'ok',
            'database' => 'connected',
        ]);
    });

    Route::get('/display-board', [DisplayBoardController::class, 'index']);
    Route::get('/game/sessions/{session}/summary-answers', [SummaryAnswerController::class, 'index']);
});

// Game API (Tables 7–9: Public with rate limit)
Route::middleware('throttle:20,1')->prefix('game')->group(function () {
    Route::post('/sessions', [GameSessionController::class, 'store']);
    Route::post('/sessions/{session}/report-in', [GameSessionController::class, 'reportIn']);
    Route::post('/sessions/{session}/summary-answer', [SummaryAnswerController::class, 'store']);
});

Route::middleware('throttle:60,1')->post('/game/sessions/{session}/answers', [GameSessionController::class, 'storeAnswer']);

// ล็อกอินเพื่อขอ Bearer Token
Route::middleware('throttle:login')->post('/login', [AuthController::class, 'login']);

// API ที่ต้องใช้ Token (/user ใช้ได้ทุกบัญชี, ที่เหลือเฉพาะ Role admin)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    Route::middleware('role:admin')->get('/users', [UserController::class, 'index']);

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/sessions', [AdminSessionController::class, 'index']);
        Route::patch('/sessions/{session}/visibility', [AdminSessionController::class, 'updateVisibility']);
        Route::delete('/sessions/{session}', [AdminSessionController::class, 'destroy']);
    });
});
