<?php

use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

Route::get('/', [MessageController::class, 'index']);

// Сохранение сообщения
Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
