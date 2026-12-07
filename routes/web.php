<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\LanguageController;
Route::get('/', [ContentController::class, 'index'])->name('contents.index');
Route::get('/create', [ContentController::class, 'create']);
Route::post('/contents', [ContentController::class, 'store'])->name('contents.store');
Route::get('/create_langauge', [LanguageController::class,'create']);
Route::post('/langauge', [LanguageController::class,'store'])->name('languages.store');