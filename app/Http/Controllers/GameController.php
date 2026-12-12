<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Каталог игр: поиск, фильтр по жанру, сортировка, пагинация.
     */
    public function index(Request $request)
    {
        // Начинаем запрос к базе
        $query = Game::query();

        // Поиск по названию (если в адресе есть ?search=...)
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Фильтр по жанру (если выбран в выпадающем списке)
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        // Сортировка: по рейтингу, году, названию или дате добавления
        match ($request->get('sort', 'new')) {
            'rating' => $query->orderByDesc('rating'),
            'year'   => $query->orderByDesc('year'),
            'title'  => $query->orderBy('title'),
            default  => $query->latest(), // 'new' — сначала новые
        };

        // Пагинация по 12 игр; withQueryString сохраняет параметры поиска в ссылках страниц
        $games = $query->paginate(12)->withQueryString();

        // Список всех жанров для фильтра (берём уникальные из базы)
        $genres = Game::select('genre')->distinct()->orderBy('genre')->pluck('genre');

        return view('games.index', compact('games', 'genres'));
    }

    /**
     * Форма создания новой игры.
     */
    public function create()
    {
        return view('games.create');
    }

    /**
     * Сохранение новой игры в базу.
     */
    public function store(StoreGameRequest $request)
    {
        // validated() возвращает только проверенные валидацией данные
        Game::create($request->validated());

        // flash-сообщение покажется один раз на следующей странице
        return redirect()->route('games.index')
            ->with('success', 'Игра успешно добавлена в каталог!');
    }

    /**
     * Страница одной игры.
     */
    public function show(Game $game)
    {
        return view('games.show', compact('game'));
    }

    /**
     * Форма редактирования игры.
     */
    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    /**
     * Обновление игры в базе.
     */
    public function update(UpdateGameRequest $request, Game $game)
    {
        $game->update($request->validated());

        return redirect()->route('games.index')
            ->with('success', 'Игра «' . $game->title . '» обновлена!');
    }

    /**
     * Удаление игры.
     */
    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()->route('games.index')
            ->with('success', 'Игра «' . $game->title . '» удалена из каталога.');
    }
}
