<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Game>
 */
class GameFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Списки для случайной генерации данных
        $genres = [
            'Экшен', 'Приключения', 'RPG', 'Шутер', 'Головоломка',
            'Стратегия', 'Симулятор', 'Гонки', 'Хоррор', 'Спорт',
        ];

        $platforms = ['PC', 'PlayStation 5', 'Xbox Series X', 'Nintendo Switch', 'Mobile'];

        return [
            'title'       => fake()->unique()->words(3, true),
            'genre'       => fake()->randomElement($genres),
            'platform'    => fake()->randomElement($platforms),
            'year'        => fake()->numberBetween(1990, date('Y')),
            'rating'      => fake()->randomFloat(1, 1, 10),
            'description' => fake()->paragraphs(2, true),
        ];
    }
}
