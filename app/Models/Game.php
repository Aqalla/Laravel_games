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
    ];

    // Приведение типов: rating будет числом, а не строкой
    protected $casts = [
        'rating' => 'float',
        'year'   => 'integer',
    ];
}
