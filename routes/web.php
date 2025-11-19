<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'landing'])->name('landing');

Route::resource('items', ItemController::class);
Route::resource('categories', CategoryController::class)->except(['create','edit','show']);
Route::get('/claim/{item}', [ClaimController::class, 'create'])->name('claim.create');
Route::post('/claim/{item}', [ClaimController::class, 'store'])->name('claim.store');
