<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Каталог игр') — {{ config('site.name') }}</title>

    {{-- Шрифты Google Fonts: Inter для текста, Space Grotesk для заголовков --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- Весь кастомный CSS лежит в public/css/app.css --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- ===== Шапка сайта ===== --}}
    <header class="header">
        <div class="container header-inner">
            {{-- Логотип-ссылка на каталог --}}
            <a href="{{ route('games.index') }}" class="logo">
                <span class="logo-icon">🎮</span>
                <span class="logo-text">Каталог игр</span>
            </a>

            <nav class="header-nav">
                {{-- Ссылка «Добавить игру» — только для авторизованных --}}
                @auth
                    <a href="{{ route('games.create') }}" class="btn btn-primary btn-sm">+ Добавить игру</a>
                @endauth

                {{-- Блок авторизации --}}
                @guest
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Войти</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Регистрация</a>
                @endguest
                @auth
                    <a href="{{ route('games.index', ['mine' => 1]) }}" class="btn btn-ghost btn-sm">Мои игры</a>
                    <span class="user-name">👤 {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Выйти</button>
                    </form>
                @endauth

                {{-- Переключатель светлой/тёмной темы --}}
                <button id="theme-toggle" class="theme-toggle" title="Сменить тему" aria-label="Сменить тему">
                    <span class="theme-icon">🌙</span>
                </button>
            </nav>
        </div>
    </header>

    <main class="container main">
        {{-- Flash-сообщения: показываются один раз после редиректа --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        {{-- Сюда каждая страница вставляет своё содержимое --}}
        @yield('content')
    </main>

    {{-- ===== Футер с именем автора из конфига ===== --}}
    <footer class="footer">
        <div class="container">
            <p>Сделано с ♥ для учебных целей · Автор: <strong>{{ config('site.name') }}</strong></p>
        </div>
    </footer>

    {{-- Скрипт переключения темы (тёмная тема хранится в localStorage) --}}
    <script>
        (function () {
            // При загрузке применяем сохранённую тему
            const saved = localStorage.getItem('theme') || 'light';
            document.documentElement.dataset.theme = saved;

            document.getElementById('theme-toggle').addEventListener('click', function () {
                const current = document.documentElement.dataset.theme;
                const next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.dataset.theme = next;
                localStorage.setItem('theme', next);
                this.querySelector('.theme-icon').textContent = next === 'dark' ? '☀️' : '🌙';
            });

            // Подставляем правильную иконку при загрузке
            document.querySelector('.theme-icon').textContent =
                document.documentElement.dataset.theme === 'dark' ? '☀️' : '🌙';
        })();
    </script>
    @yield('scripts')
</body>
</html>
