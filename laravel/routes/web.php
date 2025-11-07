<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;

Route::get('/upload', [ImageController::class, 'showForm'])->name('upload.form');
Route::post('/upload', [ImageController::class, 'upload'])->name('upload.image');
