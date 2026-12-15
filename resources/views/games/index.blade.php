@extends('layouts.app')

@section('title', 'Каталог игр')

@section('content')
    {{-- ===== Заголовок и кнопка добавления ===== --}}
    <div class="page-header">
        <div>
            <h1>Каталог игр</h1>
            <p class="muted">Всего игр: {{ $games->total() }}</p>
        </div>
        @can('create', \App\Models\Game::class)
            <a href="{{ route('games.create') }}" class="btn btn-primary">+ Добавить игру</a>
        @endcan
    </div>

    {{-- ===== Панель поиска, фильтров и сортировки ===== --}}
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

        {{-- Фильтр по платформе --}}
        <select name="platform" class="input">
            <option value="">Все платформы</option>
            @foreach ($platforms as $platform)
                <option value="{{ $platform }}" @selected(request('platform') === $platform)>{{ $platform }}</option>
            @endforeach
        </select>

        {{-- Сортировка --}}
        <select name="sort" class="input">
            <option value="new"    @selected(request('sort', 'new') === 'new')>Сначала новые</option>
            <option value="rating" @selected(request('sort') === 'rating')>По рейтингу</option>
            <option value="year"   @selected(request('sort') === 'year')>По году</option>
            <option value="title"  @selected(request('sort') === 'title')>По названию</option>
        </select>

        {{-- «Только мои игры» — только для авторизованных --}}
        @auth
            <label class="mine-toggle">
                <input type="checkbox" name="mine" value="1" @checked(request('mine'))>
                Только мои игры
            </label>
        @endauth

        <button type="submit" class="btn btn-secondary">Применить</button>

        {{-- Если есть активные фильтры — показать ссылку сброса --}}
        @if (request()->filled('search') || request()->filled('genre') || request()->filled('platform')
             || request()->filled('mine') || request('sort', 'new') !== 'new')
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
                    <a href="{{ route('games.show', $game) }}" class="game-cover">
                        @include('games._cover')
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
                            @if ($game->user)
                                · <span class="muted">{{ $game->user->name }}</span>
                            @endif
                        </p>

                        {{-- Кнопки действий --}}
                        <div class="game-actions">
                            <a href="{{ route('games.show', $game) }}" class="btn btn-ghost btn-sm">Подробнее</a>

                            @can('update', $game)
                                <a href="{{ route('games.edit', $game) }}" class="btn btn-ghost btn-sm">✏️</a>
                            @endcan

                            @can('delete', $game)
                                <form method="POST" action="{{ route('games.destroy', $game) }}"
                                      onsubmit="return confirm(@js("Удалить игру «{$game->title}»?"));">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑</button>
                                </form>
                            @endcan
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
