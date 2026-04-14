<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::get('/queue-stats', [ApiController::class, 'queueStats']);
Route::get('/available-slots', [ApiController::class, 'availableSlots']);