<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\TasksController;
use App\Http\Controllers\MailController;
use Illuminate\Support\Facades\Session;

// Home route with authentication check
Route::get('/', function () {
    if (Session::has('google_token')) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// Debug route to check session state
Route::get('/debug', function () {
    return response()->json([
        'has_token' => Session::has('google_token'),
        'has_user' => Session::has('google_user'),
        'token_data' => Session::get('google_token'),
        'user_data' => Session::get('google_user'),
    ]);
});

// Auth routes
Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirectToGoogle')->name('google.login');
    Route::get('auth/google/callback', 'handleGoogleCallback')->name('google.callback');
});

// Protected routes
Route::middleware(['web', \App\Http\Middleware\GoogleAuthenticated::class])->group(function () {
    Route::get('/dashboard', [GoogleController::class, 'dashboard'])->name('dashboard');
    
    // Calendar routes
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    
    // Tasks routes
    Route::get('/tasks', [TasksController::class, 'index'])->name('tasks');
    
    // Mail routes
    Route::get('/mail', [MailController::class, 'index'])->name('mail');
});
