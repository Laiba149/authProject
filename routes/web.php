<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; 


Route::get('/login',[AuthController::class,'login'])->name('login');
Route::get('/login',[AuthController::class,'show'])->name('login');
Route::post('/login',[AuthController::class,'store'])->name('login');




Route::get('/register', [AuthController::class,'login'])->name('register');


Route::post('/register', [AuthController::class,'store'])->name('store');


Route::get('/signin', [AuthController::class,'signin'])->name('signin');