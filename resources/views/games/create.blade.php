@extends('layouts.app')

@section('title', 'Новая игра')

@section('content')
    <div class="page-header">
        <h1>Добавить игру</h1>
    </div>

    {{-- Форма создания: отправляет POST на games.store --}}
    <div class="card form-card">
        <form method="POST" action="{{ route('games.store') }}" class="game-form" enctype="multipart/form-data">
            @csrf

            @include('games._form')

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{ route('games.index') }}" class="btn btn-ghost">Отмена</a>
            </div>
        </form>
    </div>
@endsection
