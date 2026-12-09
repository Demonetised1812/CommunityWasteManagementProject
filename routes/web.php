<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecyclingController;
use App\Http\Controllers\ReportController;

// Main page navigation routes  
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/recycling', [RecyclingController::class, 'index'])->name('recycling');
Route::get('/reporting', [ReportController::class, 'index'])->name('reporting');

// Automatically generates CRUD routes for the resource controllers
Route::resource('recycling', RecyclingController::class);
Route::resource('report', ReportController::class);
