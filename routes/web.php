<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodolistController;

Route::get('/', function () {
    return view('home');
});


Route::get('/',[TodolistController::class,'index'])->name('index.home');
Route::post('/',[TodolistController::class,'store']);
Route::get('/delete/{id}',[TodolistController::class,'destroy']);
Route::get('/edit/{id}',[TodolistController::class,'edit']);
Route::post('/edit/{id}',[TodolistController::class,'update']);
