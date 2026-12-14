<?php

use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\CicilanMobilController;
use App\Http\Controllers\Api\ValidationController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/loginuser', [AuthController::class, 'loginuser']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/instalments', [CicilanMobilController::class, 'showall'])->Middleware('auth:sanctum');
Route::get('/instalments/{id}', [CicilanMobilController::class, 'show'])->Middleware('auth:sanctum');
Route::get('/instalments/application/{id}', [CicilanMobilController::class, 'showapplications'])->Middleware('auth:sanctum');
Route::post('/instalments/apply', [CicilanMobilController::class, 'store'])->middleware('auth:sanctum');
Route::put('/instalments/apply/{id}', [CicilanMobilController::class, 'update'])->middleware('auth:sanctum');

// --- crud buat validations -- \\
Route::post('/validations', [ValidationController::class, 'store'])->middleware('auth:sanctum');
Route::get('/validations/{id}', [ValidationController::class, 'show'])->middleware('auth:sanctum');
Route::get('/validations', [ValidationController::class, 'showall'])->middleware('auth:sanctum');
Route::put('/validations/{id}', [ValidationController::class, 'update'])->middleware('auth:sanctum');


Route::get('/cekk', [CicilanMobilController::class, 'instalmentsociety'])->middleware('auth:sanctum');