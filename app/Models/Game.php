<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    // HasFactory нужен, чтобы работала фабрика GameFactory
    use HasFactory;

    // Какие поля можно массово заполнять через create()/update()
    protected $fillable = [
        'title',
        'genre',
        'platform',
        'year',
        'rating',
        'description',
        'user_id',
        'image',
    ];

    // Приведение типов: rating будет числом, а не строкой
    protected $casts = [
        'rating' => 'float',
        'year' => 'integer',
    ];

    // Игра принадлежит пользователю, который её добавил
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
