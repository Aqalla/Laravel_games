# Каталог игр

Учебный проект на **Laravel 13**: каталог видеоигр с полным CRUD,
поиском, фильтрами, сортировкой и пагинацией. База данных — **SQLite**.

Автор: **user** (имя задаётся в `config/site.php`).

## Возможности

- CRUD для игр: название, жанр, платформа, год, рейтинг 1–10, описание
- Список карточками в сетке, пагинация по 12 штук (Bootstrap 5)
- Поиск по названию, фильтр по жанру, сортировка — всё работает вместе с пагинацией
- Страница отдельной игры
- Валидация форм на русском (Form Request)
- Удаление с подтверждением, flash-сообщения
- Светлая и тёмная тема (переключатель в шапке)
- 100 тестовых игр через сидер и фабрику

## Запуск на macOS

Требования: PHP 8.3+ и Composer.

```bash
# 1. Установить зависимости
composer install

# 2. Скопировать настройки окружения
cp .env.example .env

# 3. Сгенерировать ключ приложения
php artisan key:generate

# 4. Создать файл базы SQLite (если его ещё нет)
touch database/database.sqlite

# 5. Накатить миграции и заполнить базу 100 играми
php artisan migrate --seed

# 6. Запустить сервер
php artisan serve
```

Откройте в браузере: **http://127.0.0.1:8000**

Остановить сервер: `Ctrl + C` в терминале.

## Структура файлов

| Файл / папка | За что отвечает |
|---|---|
| `app/Models/Game.php` | Модель игры:fillable-поля и приведение типов |
| `app/Http/Controllers/GameController.php` | Вся логика CRUD: список с поиском/фильтром/сортировкой, сохранение, удаление |
| `app/Http/Requests/StoreGameRequest.php` | Правила валидации при создании игры (наследуется и для редактирования) |
| `app/Http/Requests/UpdateGameRequest.php` | Валидация при редактировании (наследует правила Store) |
| `app/Providers/AppServiceProvider.php` | Подключение стилей пагинации Bootstrap 5 |
| `config/site.php` | Имя автора сайта (`config('site.name')`) |
| `routes/web.php` | Роуты: `/` редиректит в каталог, `Route::resource('games', ...)` |
| `database/migrations/..._create_games_table.php` | Структура таблицы `games` |
| `database/factories/GameFactory.php` | Генератор случайных игр для тестовых данных |
| `database/seeders/GameSeeder.php` | Сидер: создаёт 100 игр |
| `database/seeders/DatabaseSeeder.php` | Главный сидер, вызывает GameSeeder |
| `resources/views/layouts/app.blade.php` | Общий layout: шапка, футер, тема, flash-сообщения |
| `resources/views/games/index.blade.php` | Каталог: сетка карточек, поиск, фильтры, пагинация |
| `resources/views/games/_form.blade.php` | Общая форма полей (create + edit) |
| `resources/views/games/create.blade.php` | Страница добавления игры |
| `resources/views/games/edit.blade.php` | Страница редактирования игры |
| `resources/views/games/show.blade.php` | Страница одной игры |
| `public/css/app.css` | Весь кастомный CSS: темы, карточки, кнопки, адаптив |

## Полезные команды

```bash
php artisan migrate:fresh --seed   # пересоздать БД и заполнить заново
php artisan serve                  # локальный сервер
php artisan route:list             # список роутов
```
