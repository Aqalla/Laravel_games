<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Заполняем каталог 100 играми и создаём демо-пользователя
        $this->call(GameSeeder::class);
    }
}
