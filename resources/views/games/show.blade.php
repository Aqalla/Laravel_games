@extends('layouts.app')

@section('title', $game->title)

@section('content')
    <div class="page-header">
        <h1>{{ $game->title }}</h1>
        <div class="game-actions">
            @can('update', $game)
                <a href="{{ route('games.edit', $game) }}" class="btn btn-secondary">✏️ Редактировать</a>
            @endcan
            @can('delete', $game)
                <form method="POST" action="{{ route('games.destroy', $game) }}"
                      onsubmit="return confirm(@js("Удалить игру «{$game->title}»?"));">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">🗑 Удалить</button>
                </form>
            @endcan
        </div>
    </div>

    {{-- Страница одной игры --}}
    <div class="card detail-card">
        <div class="detail-cover">
            @include('games._cover')
        </div>

        <div class="detail-body">
            <div class="game-meta">
                <span class="badge">{{ $game->genre }}</span>
                <span class="rating">★ {{ number_format($game->rating, 1) }}</span>
                <span class="muted">{{ $game->platform }} · {{ $game->year }}</span>
                @if ($game->user)
                    <span class="muted">· Автор: {{ $game->user->name }}</span>
                @endif
            </div>

            <h2>Описание</h2>
            <p>{{ $game->description ?? 'Описание отсутствует.' }}</p>
        </div>
    </div>

    <a href="{{ route('games.index') }}" class="btn btn-ghost">← Назад к каталогу</a>
@endsection
