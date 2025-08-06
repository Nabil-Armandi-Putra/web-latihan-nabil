<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\TrainerController;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Packages page
Route::get('/packages', [PackageController::class, 'index'])->name('packages');

// Activities page
Route::get('/activities', [ActivityController::class, 'index'])->name('activities');

// Trainers page
Route::get('/trainers', [TrainerController::class, 'index'])->name('trainers');

// Contact page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Authentication routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Dashboard (protected route - would need authentication middleware in real app)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
