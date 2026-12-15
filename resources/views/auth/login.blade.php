@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <div class="page-header">
        <h1>Вход в аккаунт</h1>
    </div>

    <div class="card form-card auth-card">
        <form method="POST" action="{{ route('login') }}" class="game-form">
            @csrf

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" class="input @error('email') input-error @enderror"
                       value="{{ old('email') }}" required autofocus>
                @error('email')<p class="error-text">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="password">Пароль *</label>
                <input type="password" id="password" name="password" class="input @error('password') input-error @enderror"
                       required>
                @error('password')<p class="error-text">{{ $message }}</p>@enderror
            </div>

            <div class="form-group form-checkbox">
                <label for="remember">
                    <input type="checkbox" id="remember" name="remember" value="1"
                           @checked(old('remember'))>
                    Запомнить меня
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Войти</button>
                <a href="{{ route('register') }}" class="btn btn-ghost">Регистрация</a>
            </div>
        </form>
    </div>
@endsection
