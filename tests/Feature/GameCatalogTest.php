<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GameCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function gameData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Тестовая игра',
            'genre' => 'RPG',
            'platform' => 'PC',
            'year' => 2024,
            'rating' => 8.5,
            'description' => 'Описание тестовой игры',
        ], $overrides);
    }

    public function test_user_can_register_login_and_logout(): void
    {
        // Регистрация
        $this->post('/register', [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('games.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ivan@example.com']);

        // Выход
        $this->post('/logout')->assertRedirect(route('games.index'));
        $this->assertGuest();

        // Вход
        $this->post('/login', [
            'email' => 'ivan@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('games.index'));

        $this->assertAuthenticated();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'correct-password',
        ]);

        $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_guest_can_view_catalog_but_not_create_or_delete(): void
    {
        $game = Game::factory()->create();

        $this->get('/games')->assertOk();
        $this->get('/games/'.$game->id)->assertOk();

        // Гость не может открыть форму создания — редирект на /login
        $this->get('/games/create')->assertRedirect('/login');

        // Гость не может удалить игру — редирект на /login
        $this->delete('/games/'.$game->id)->assertRedirect('/login');
        $this->assertDatabaseHas('games', ['id' => $game->id]);
    }

    public function test_authorized_user_can_create_update_and_delete_game_with_image(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        // Создание игры с обложкой
        $image = UploadedFile::fake()->image('cover.jpg', 400, 250);

        $this->actingAs($user)
            ->post('/games', $this->gameData(['image' => $image]))
            ->assertRedirect(route('games.index'));

        $game = Game::first();
        $this->assertNotNull($game);
        $this->assertSame($user->id, $game->user_id);
        $this->assertNotNull($game->image);
        Storage::disk('public')->assertExists($game->image);

        // Обновление со сменой фото
        $newImage = UploadedFile::fake()->image('cover2.png', 400, 250);
        $oldPath = $game->image;

        $this->actingAs($user)
            ->put('/games/'.$game->id, $this->gameData([
                'title' => 'Обновлённая игра',
                'image' => $newImage,
            ]))
            ->assertRedirect(route('games.index'));

        $game->refresh();
        $this->assertSame('Обновлённая игра', $game->title);
        $this->assertNotSame($oldPath, $game->image);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($game->image);

        // Удаление игры удаляет и файл обложки
        $imagePath = $game->image;
        $this->actingAs($user)
            ->delete('/games/'.$game->id)
            ->assertRedirect(route('games.index'));

        $this->assertDatabaseMissing('games', ['id' => $game->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_user_cannot_edit_or_delete_another_users_game(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $other = User::factory()->create();
        $game = Game::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->get('/games/'.$game->id.'/edit')
            ->assertForbidden();

        $this->actingAs($other)
            ->put('/games/'.$game->id, $this->gameData())
            ->assertForbidden();

        $this->actingAs($other)
            ->delete('/games/'.$game->id)
            ->assertForbidden();

        $this->assertDatabaseHas('games', ['id' => $game->id]);
    }

    public function test_filters_by_platform_and_mine(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        Game::factory()->create(['platform' => 'PC', 'title' => 'Игра на ПК', 'user_id' => $user->id]);
        Game::factory()->create(['platform' => 'PlayStation 5', 'title' => 'Игра на PS5', 'user_id' => $other->id]);

        $this->get('/games?platform=PC')->assertOk()
            ->assertSee('Игра на ПК')
            ->assertDontSee('Игра на PS5');

        $this->actingAs($user)
            ->get('/games?mine=1')
            ->assertOk();
    }
}
