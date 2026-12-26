<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
// use App\Http\Middleware\LogRequest;
use App\Http\Controllers\ProfileController;

// Home Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Job Routes
Route::resource('jobs', JobController::class);
//* 1. Auth middleware on only [create, edit, update, destroy] routes
Route::resource('jobs', JobController::class)
    ->middleware('auth')
    ->only(['create', 'edit', 'update', 'destroy']);

//* 2. Excepting [create, edit, update, destroy] routes
Route::resource('jobs', JobController::class)
    ->except(['create', 'edit', 'update', 'destroy']);

Route::middleware('guest')->group(function() {
    // Register routes
    Route::get('/register', [RegisterController::class, 'register'])
        ->name('register');
        // ->middleware(LogRequest::class);
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    
    // Login routes
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');

// Profile
// Dashboard Routes
Route::put('/profile', [ProfileController::class, 'update'])
    ->name('profile.update')
    ->middleware('auth');