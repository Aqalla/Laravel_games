{{--
    Обложка игры: реальное фото из storage или SVG-заглушка.
    Ожидает переменную $game.
--}}
@if ($game->image)
    <img src="{{ asset('storage/' . $game->image) }}"
         alt="Обложка: {{ $game->title }}" loading="lazy">
@else
    <svg class="game-cover-placeholder" viewBox="0 0 400 250" preserveAspectRatio="xMidYMid slice"
         role="img" aria-label="Нет обложки: {{ $game->title }}">
        <rect width="400" height="250" fill="var(--card-bg, #1e1e2e)"/>
        <rect width="400" height="250" fill="url(#ph-grad)" opacity="0.15"/>
        <defs>
            <linearGradient id="ph-grad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#6366f1"/>
                <stop offset="1" stop-color="#22d3ee"/>
            </linearGradient>
        </defs>
        <text x="50%" y="46%" text-anchor="middle" dominant-baseline="middle"
              font-family="Inter, sans-serif" font-size="64">🎮</text>
        <text x="50%" y="66%" text-anchor="middle" dominant-baseline="middle"
              font-family="Inter, sans-serif" font-size="18" fill="#9ca3af">Нет обложки</text>
    </svg>
@endif
