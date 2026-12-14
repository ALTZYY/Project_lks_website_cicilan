<?php

use App\Http\Controllers\Api\CicilanMobilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ValidationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::post('/society/login', [AuthController::class, 'loginuser'])
    ->name('societylogin');

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth:society')->group(function () {
    Route::view('/dashboard-society', 'dashboard-society')->name('dashboard.society');
    Route::get('/society/validations', [ValidationController::class, 'societyIndex'])
        ->name('society.validations');
    Route::get('/society/instalments', [CicilanMobilController::class, 'instalmentsociety'])
        ->name('society.instalments');
    Route::post('/logout', function (Request $request) {
        Auth::guard('society')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('vue');
    })->name('logout');
    Route::view('/instalment-cars', 'instalment-cars')->name('instalment.cars');
    Route::view('/list-cars', 'list-cars')->name('list.cars');
    Route::get('/society/cars', [CicilanMobilController::class, 'showallSociety'])
    ->name('society.cars');
});

Route::view('/vue', 'vue')->name('vue');

// Route::view('/dashboard-society', 'dashboard-society')->name('dashboard.society');

Route::view('/validate-society', 'validate-society')->name('validate.society');

// Route::view('/list-cars', 'list-cars')->name('list.cars');

// Route::view('/instalment-cars', 'instalment-cars')->name('instalment.cars');
