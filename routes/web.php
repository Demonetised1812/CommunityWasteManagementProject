<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecyclingController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

// Automatically generates CRUD routes for the resource controllers
Route::resource('recycling', RecyclingController::class);
Route::resource('report', ReportController::class);
