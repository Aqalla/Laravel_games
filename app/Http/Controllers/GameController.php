<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    /**
     * Каталог игр: поиск, фильтры по жанру/платформе, «только мои»,
     * сортировка, пагинация.
     */
    public function index(Request $request)
    {
        $query = Game::with('user');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        if ($request->filled('platform')) {
            $query->where('platform', $request->platform);
        }

        // «Только мои игры» — доступно авторизованным пользователям
        if ($request->boolean('mine') && $request->user()) {
            $query->where('user_id', $request->user()->id);
        }

        match ($request->get('sort', 'new')) {
            'rating' => $query->orderByDesc('rating'),
            'year' => $query->orderByDesc('year'),
            'title' => $query->orderBy('title'),
            default => $query->latest(),
        };

        $games = $query->paginate(12)->withQueryString();

        $genres = Game::select('genre')->distinct()->orderBy('genre')->pluck('genre');
        $platforms = Game::select('platform')->distinct()->orderBy('platform')->pluck('platform');

        return view('games.index', compact('games', 'genres', 'platforms'));
    }

    /**
     * Форма создания новой игры (только для авторизованных).
     */
    public function create()
    {
        $this->authorize('create', Game::class);

        return view('games.create');
    }

    /**
     * Сохранение новой игры в базу.
     */
    public function store(StoreGameRequest $request)
    {
        $this->authorize('create', Game::class);

        $data = $request->validated();
        unset($data['image']);
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('games', 'public');
        }

        Game::create($data);

        return redirect()->route('games.index')
            ->with('success', 'Игра успешно добавлена в каталог!');
    }

    /**
     * Страница одной игры.
     */
    public function show(Game $game)
    {
        $this->authorize('view', $game);

        return view('games.show', compact('game'));
    }

    /**
     * Форма редактирования игры (только владельцу).
     */
    public function edit(Game $game)
    {
        $this->authorize('update', $game);

        return view('games.edit', compact('game'));
    }

    /**
     * Обновление игры в базе.
     */
    public function update(UpdateGameRequest $request, Game $game)
    {
        $this->authorize('update', $game);

        $data = $request->validated();
        unset($data['image'], $data['remove_image']);

        // Загрузка новой обложки
        if ($request->hasFile('image')) {
            $this->deleteCoverIfOrphaned($game);
            $data['image'] = $request->file('image')->store('games', 'public');
        } elseif ($request->boolean('remove_image')) {
            // Чекбокс «Удалить обложку»
            $this->deleteCoverIfOrphaned($game);
            $data['image'] = null;
        }

        $game->update($data);

        return redirect()->route('games.index')
            ->with('success', 'Игра «'.$game->title.'» обновлена!');
    }

    /**
     * Удаление игры (только владельцу) вместе с файлом обложки.
     */
    public function destroy(Game $game)
    {
        $this->authorize('delete', $game);

        $this->deleteCoverIfOrphaned($game);

        $game->delete();

        return redirect()->route('games.index')
            ->with('success', 'Игра «'.$game->title.'» удалена из каталога.');
    }

    /**
     * Удаляет файл обложки с диска public, только если на него
     * больше не ссылается ни одна другая игра (обложки могут
     * быть общими, например у сидированных игр одного жанра).
     */
    private function deleteCoverIfOrphaned(Game $game): void
    {
        if (! $game->image) {
            return;
        }

        $stillUsed = Game::where('image', $game->image)
            ->where('id', '!=', $game->id)
            ->exists();

        if (! $stillUsed) {
            Storage::disk('public')->delete($game->image);
        }
    }
}
