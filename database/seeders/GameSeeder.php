<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Заполняет каталог 100 случайными играми через фабрику.
     */
    public function run(): void
    {
        Game::factory(100)->create();
    }
}
