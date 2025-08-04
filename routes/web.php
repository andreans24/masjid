<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;


Route::get('/', [HomeController::class, 'index'])->name('front');
Route::get('/settings', [SettingsController::class, 'settings'])->name('settings');