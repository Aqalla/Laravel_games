<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

// Главная страница сразу отправляет в каталог игр
Route::get('/', function () {
    return redirect()->route('games.index');
});

// Ресурсный роут: создаёт все 7 CRUD-маршрутов для игр
// games.index, games.create, games.store, games.show, games.edit, games.update, games.destroy
Route::resource('games', GameController::class);
