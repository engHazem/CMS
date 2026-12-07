<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\LanguageController;
Route::get('/', [ContentController::class, 'index'])->name('contents.index');
Route::get('/contents/create', [ContentController::class, 'create'])->name('contents.create');
Route::post('/contents', [ContentController::class, 'store'])->name('contents.store');
Route::post('/contents/{id}/delete', [ContentController::class, 'destroy'])->name('contents.destroy');
Route::post('/languages/{id}/delete', [LanguageController::class, 'destroy'])->name('languages.destroy');
Route::get('/langauge/create', [LanguageController::class, 'create'])->name('languages.create');
Route::post('/langauge', [LanguageController::class,'store'])->name('languages.store');
Route::get('/languages/{id}/contents', [ContentController::class, 'byLanguage'])->name('languages.contents');
Route::get('/contents/{id}', [ContentController::class, 'show'])->name('contents.show');
Route::get('/contents/{id}/edit', [ContentController::class, 'edit'])->name('contents.edit');
Route::put('/contents/{id}', [ContentController::class, 'update'])->name('contents.update');