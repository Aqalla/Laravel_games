<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GameSeeder extends Seeder
{
    /**
     * Заполняет каталог 100 случайными играми через фабрику.
     * Все игры привязываются к демо-пользователю и получают
     * локальную SVG-обложку по своему жанру.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Демо Пользователь',
                'password' => 'password',
            ]
        );

        $games = Game::factory(100)->create(['user_id' => $user->id]);

        // Генерируем по одной SVG-обложке на каждый жанр и раздаём играм
        $covers = $this->generateCovers($games->pluck('genre')->unique()->values()->all());

        foreach ($games->groupBy('genre') as $genre => $items) {
            Game::whereIn('id', $items->pluck('id'))
                ->update(['image' => $covers[$genre]]);
        }
    }

    /**
     * Создаёт градиентные SVG-постеры (по одному на жанр)
     * в storage/app/public/games/ и возвращает карту «жанр => путь».
     *
     * @param  array<int, string>  $genres
     * @return array<string, string>
     */
    private function generateCovers(array $genres): array
    {
        $covers = [];

        foreach ($genres as $i => $genre) {
            // Разные пары оттенков для каждого постера
            $hue1 = ($i * 47) % 360;
            $hue2 = ($hue1 + 55) % 360;
            $label = e(mb_strtoupper($genre));

            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="250" viewBox="0 0 400 250">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="hsl({$hue1}, 65%, 48%)"/>
      <stop offset="1" stop-color="hsl({$hue2}, 65%, 28%)"/>
    </linearGradient>
  </defs>
  <rect width="400" height="250" fill="url(#bg)"/>
  <circle cx="340" cy="40" r="90" fill="rgba(255,255,255,0.08)"/>
  <circle cx="60" cy="220" r="110" fill="rgba(255,255,255,0.06)"/>
  <rect x="24" y="24" width="352" height="202" rx="14" fill="none" stroke="rgba(255,255,255,0.25)" stroke-width="2"/>
  <text x="200" y="118" text-anchor="middle" dominant-baseline="middle"
        font-family="Arial, Helvetica, sans-serif" font-size="34" font-weight="bold"
        fill="#ffffff" letter-spacing="4">{$label}</text>
  <text x="200" y="160" text-anchor="middle" dominant-baseline="middle"
        font-family="Arial, Helvetica, sans-serif" font-size="15"
        fill="rgba(255,255,255,0.75)" letter-spacing="6">GAME CATALOG</text>
</svg>
SVG;

            $path = 'games/'.Str::slug($genre).'.svg';
            Storage::disk('public')->put($path, $svg);
            $covers[$genre] = $path;
        }

        return $covers;
    }
}
