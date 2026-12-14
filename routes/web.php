<?php

use App\Http\Controllers\Admin\DemoResetController;
use App\Http\Controllers\Admin\GuideItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\RecyclingController;
use App\Http\Controllers\RecyclingGuideController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/impact', ImpactController::class)->name('impact');
Route::post('/locale', LocaleController::class)->name('locale');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'update'])->name('profile.update');

    Route::resource('report', ReportController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::patch('/report/{report}/status', [ReportController::class, 'updateStatus'])->name('report.status');

    Route::get('/recycling/guide', RecyclingGuideController::class)->middleware('throttle:30,1')->name('recycling.guide');
    Route::resource('recycling', RecyclingController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::patch('/recycling/{recycling}/verify', [RecyclingController::class, 'verify'])->name('recycling.verify');

    Route::get('/photos/reports/{photo}', [PhotoController::class, 'report'])->name('photos.report');
    Route::get('/photos/recycling/{photo}', [PhotoController::class, 'recycling'])->name('photos.recycling');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('guide-items', GuideItemController::class)->except('show');
        Route::post('/demo/reset', DemoResetController::class)->name('demo.reset');
    });
});
