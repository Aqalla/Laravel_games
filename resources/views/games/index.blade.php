@extends('layouts.app')

@section('title', 'Каталог игр')

@section('content')
    {{-- ===== Заголовок и кнопка добавления ===== --}}
    <div class="page-header">
        <div>
            <h1>Каталог игр</h1>
            <p class="muted">Всего игр: {{ $games->total() }}</p>
        </div>
        <a href="{{ route('games.create') }}" class="btn btn-primary">+ Добавить игру</a>
    </div>

    {{-- ===== Панель поиска, фильтра и сортировки ===== --}}
    <form method="GET" action="{{ route('games.index') }}" class="filters">
        {{-- Поиск по названию --}}
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="🔍 Поиск по названию…" class="input">

        {{-- Фильтр по жанру --}}
        <select name="genre" class="input">
            <option value="">Все жанры</option>
            @foreach ($genres as $genre)
                <option value="{{ $genre }}" @selected(request('genre') === $genre)>{{ $genre }}</option>
            @endforeach
        </select>

        {{-- Сортировка --}}
        <select name="sort" class="input">
            <option value="new"    @selected(request('sort', 'new') === 'new')>Сначала новые</option>
            <option value="rating" @selected(request('sort') === 'rating')>По рейтингу</option>
            <option value="year"   @selected(request('sort') === 'year')>По году</option>
            <option value="title"  @selected(request('sort') === 'title')>По названию</option>
        </select>

        <button type="submit" class="btn btn-secondary">Применить</button>

        {{-- Если есть активные фильтры — показать ссылку сброса --}}
        @if (request()->hasAny(['search', 'genre', 'sort']) && request('sort') !== 'new')
            <a href="{{ route('games.index') }}" class="btn btn-ghost">Сбросить</a>
        @endif
    </form>

    {{-- ===== Сетка карточек игр ===== --}}
    @if ($games->isEmpty())
        <p class="empty">Ничего не найдено. Попробуйте изменить запрос или добавьте новую игру.</p>
    @else
        <div class="games-grid">
            @foreach ($games as $game)
                <article class="game-card">
                    {{-- Обложка: picsum.photos генерирует картинку по seed=id --}}
                    <a href="{{ route('games.show', $game) }}" class="game-cover">
                        <img src="https://picsum.photos/seed/{{ $game->id }}/400/250"
                             alt="Обложка: {{ $game->title }}" loading="lazy">
                    </a>

                    <div class="game-body">
                        {{-- Жанр и рейтинг --}}
                        <div class="game-meta">
                            <span class="badge">{{ $game->genre }}</span>
                            <span class="rating">★ {{ number_format($game->rating, 1) }}</span>
                        </div>

                        <h3 class="game-title">
                            <a href="{{ route('games.show', $game) }}">{{ $game->title }}</a>
                        </h3>

                        <p class="game-info">
                            {{ $game->platform }} · {{ $game->year }}
                        </p>

                        {{-- Кнопки действий --}}
                        <div class="game-actions">
                            <a href="{{ route('games.show', $game) }}" class="btn btn-ghost btn-sm">Подробнее</a>
                            <a href="{{ route('games.edit', $game) }}" class="btn btn-ghost btn-sm">✏️</a>

                            {{-- Удаление: форма с подтверждением через confirm() --}}
                            <form method="POST" action="{{ route('games.destroy', $game) }}"
                                  onsubmit="return confirm('Удалить игру «{{ $game->title }}»?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">🗑</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Пагинация: withQueryString() сохраняет search/genre/sort в ссылках --}}
        <div class="pagination-wrapper">
            {{ $games->links() }}
        </div>
    @endif
@endsection
