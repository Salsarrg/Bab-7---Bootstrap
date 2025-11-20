<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonalDataController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/personal-data', [PersonalDataController::class, 'index'])->name('personal-data.index'); 
Route::get('/', [PersonalDataController::class, 'index'])->name('home');
Route::get('/edit', [PersonalDataController::class, 'edit'])->name('profile.edit');
Route::post('/update', [PersonalDataController::class, 'update'])->name('profile.update');