<?php

use App\Http\Controllers\UserController;
use App\Http\Middleware\ValidUser;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::view('register', 'register')->name('register');
Route::post('register', [UserController::class,'register'])->name('register');
Route::view('login', 'login')->name('login');

Route::post('loginMatch', [UserController::class,'login'])->name('loginMatch');
Route::get('logout', [UserController::class,'logout'])->name('logout');

// Route::get('dashboard', [UserController::class,'dashboardpage'])
//    ->name('dashboard')->middleware(ValidUser::class);
// Route::get('innerpage', [UserController::class,'innerpage'])
//    ->name('innerpage')->middleware(ValidUser::class);


   Route::middleware(ValidUser::class)->group(function () {

    Route::get('dashboard', [UserController::class,'dashboardpage'])
         ->name('dashboard');
    Route::get('innerpage', [UserController::class,'innerpage'])
         ->name('innerpage');
   });