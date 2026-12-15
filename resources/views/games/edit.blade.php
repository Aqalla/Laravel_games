@extends('layouts.app')

@section('title', 'Редактировать: ' . $game->title)

@section('content')
    <div class="page-header">
        <h1>Редактировать игру</h1>
    </div>

    {{-- Форма редактирования: POST + @method('PUT') = update --}}
    <div class="card form-card">
        <form method="POST" action="{{ route('games.update', $game) }}" class="game-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('games._form')

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                <a href="{{ route('games.index') }}" class="btn btn-ghost">Отмена</a>
            </div>
        </form>
    </div>
@endsection
