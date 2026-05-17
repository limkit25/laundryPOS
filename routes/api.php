<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

Route::get('/sync/master-data', [SyncController::class, 'getMasterData']);
Route::post('/sync/transactions', [SyncController::class, 'uploadTransaction']);
Route::post('/sync/members', [SyncController::class, 'uploadMember']);
Route::post('/sync/expenses', [SyncController::class, 'uploadExpense']);
Route::post('/sync/update-outlet', [SyncController::class, 'updateOutlet']);
Route::post('/sync/services', [SyncController::class, 'uploadService']);
Route::post('/sync/upload-proof', [SyncController::class, 'uploadProofImage']);
Route::post('/sync/upload-intake', [SyncController::class, 'uploadIntakeImage']);
Route::post('/sync/shifts', [SyncController::class, 'uploadShift']);
