<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

// Главная страница сразу отправляет в каталог игр
Route::get('/', function () {
    return redirect()->route('games.index');
});

// Авторизация: вход, регистрация, выход
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Создание, редактирование и удаление — только для авторизованных
// (гостей редиректит на /login, владельца проверяет GamePolicy)
// Важно: эти маршруты объявлены до games/{game}, чтобы /games/create не попал в show.
Route::middleware('auth')->group(function () {
    Route::get('games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('games', [GameController::class, 'store'])->name('games.store');
    Route::get('games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::put('games/{game}', [GameController::class, 'update'])->name('games.update');
    Route::patch('games/{game}', [GameController::class, 'update']);
    Route::delete('games/{game}', [GameController::class, 'destroy'])->name('games.destroy');
});

// Просмотр каталога и карточек — доступен всем, включая гостей
Route::resource('games', GameController::class)->only(['index', 'show']);
