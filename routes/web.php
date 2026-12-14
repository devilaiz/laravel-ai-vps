<?php

use App\Http\Controllers\AiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AiController::class, 'index']);
Route::post('/generate', [AiController::class, 'generate'])->name('generate');
