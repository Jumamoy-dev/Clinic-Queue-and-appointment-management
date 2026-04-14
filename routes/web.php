<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'doctors' => \App\Models\Doctor::all(),
    ]);
})->name('home');


/*
|--------------------------------------------------------------------------
| AUTH USERS ROUTES (NORMAL USERS + ADMIN CAN ACCESS)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard (ALL authenticated users)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Appointments (users can manage their own)
    Route::resource('appointments', AppointmentController::class)->except('show');

    // Profile (all logged-in users)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY ROUTES
|--------------------------------------------------------------------------
| Requires: auth + admin middleware
*/

Route::middleware(['auth', 'admin'])->group(function () {

    // Admin management pages
    Route::resource('doctors', DoctorController::class)->except('show');
    Route::resource('patients', PatientController::class)->except('show');

    // Queue management
    Route::get('/queue', [QueueController::class, 'index'])
        ->name('queue.index');

    Route::patch('/queue/{appointment}/status', [QueueController::class, 'updateStatus'])
        ->name('queue.update-status');

    Route::post('/queue/{doctor}/call-next', [QueueController::class, 'callNext'])
        ->name('queue.call-next');
});


/*
|--------------------------------------------------------------------------
| AUTH FILE (Laravel Breeze / Fortify)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';  
