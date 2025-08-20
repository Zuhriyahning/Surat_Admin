<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\SuratController; 

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    // Rute untuk mendapatkan informasi user yang sedang login
    Route::get('/user', [AuthController::class, 'user']);

    // Rute untuk logout (menghapus token saat ini)
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('surats', SuratController::class);
    Route::post('/surats/{surat}/status', [SuratController::class, 'updateStatus']);
});