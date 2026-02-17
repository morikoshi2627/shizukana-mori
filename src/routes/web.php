<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MoodClickController;
use App\Http\Controllers\BoardPostController;
use App\Http\Controllers\MeTooController;

// toppage
Route::get('/', [HomeController::class, 'index'])->name('home.index');

// 気持ちボタン
Route::post('/moods/click', [MoodClickController::class, 'store'])->name('moods.store');

// 匿名掲示板
Route::get('/board', [BoardPostController::class, 'index'])->name('board.index');
Route::post('/board', [BoardPostController::class, 'store'])->name('board.store');

// 私も（metoo）ボタン
Route::post('/board/{post}/me-too', [MeTooController::class, 'store'])
    ->name('board.me-too.store');