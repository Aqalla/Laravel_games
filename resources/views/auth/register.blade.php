@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <div class="page-header">
        <h1>Регистрация</h1>
    </div>

    <div class="card form-card auth-card">
        <form method="POST" action="{{ route('register') }}" class="game-form">
            @csrf

            <div class="form-group">
                <label for="name">Имя *</label>
                <input type="text" id="name" name="name" class="input @error('name') input-error @enderror"
                       value="{{ old('name') }}" required autofocus>
                @error('name')<p class="error-text">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" class="input @error('email') input-error @enderror"
                       value="{{ old('email') }}" required>
                @error('email')<p class="error-text">{{ $message }}</p>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Пароль *</label>
                    <input type="password" id="password" name="password" class="input @error('password') input-error @enderror"
                           required>
                    @error('password')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Повторите пароль *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="input" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
                <a href="{{ route('login') }}" class="btn btn-ghost">Уже есть аккаунт?</a>
            </div>
        </form>
    </div>
@endsection
