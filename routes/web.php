<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/society/login', [AuthController::class, 'loginuser'])
    ->name('society.login');

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth:society')->group(function () {
    Route::view('/dashboard-society', 'dashboard-society')->name('dashboard.society');
    Route::view('/list-cars', 'list-cars')->name('list.cars');
});

Route::view('/vue', 'vue')->name('vue');

// Route::view('/dashboard-society', 'dashboard-society')->name('dashboard.society');

Route::view('/validate-society', 'validate-society')->name('validate.society');

// Route::view('/list-cars', 'list-cars')->name('list.cars');

Route::view('/instalment-cars', 'instalment-cars')->name('instalment.cars');
