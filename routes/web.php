<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CasteController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\GenderController;
use App\Http\Controllers\MaritalStatusController;
use App\Http\Controllers\MotherTongueController;
use App\Http\Controllers\ReligionController;
use App\Http\Controllers\SubscriptionPlanController;

// Route::get('/', function () {
//     return view('welcome');
// });



Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::resource('genders', GenderController::class);
    Route::resource('marital-statuses', MaritalStatusController::class);
    Route::resource('religions', ReligionController::class);
    Route::resource('castes', CasteController::class);
    Route::resource('mother-tongues', MotherTongueController::class);
    Route::resource('subscription-plans', SubscriptionPlanController::class);
    Route::resource('countries', CountryController::class);
    Route::resource('districts', DistrictController::class);
    Route::resource('divisions', DivisionController::class);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});