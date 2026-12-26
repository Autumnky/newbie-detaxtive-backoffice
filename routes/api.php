<?php

use App\Http\Controllers\Api\AuthController;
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

    Route::get('/users', [UserController::class, 'index']);
});

// ล็อกอินเพื่อขอ Bearer Token
Route::post('/login', [AuthController::class, 'login']);

// API ที่ต้องใช้ Token (ข้อมูลส่วนตัวของผู้ล็อกอิน)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
});