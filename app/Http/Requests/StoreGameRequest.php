<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGameRequest extends FormRequest
{
    /**
     * Разрешаем ли выполнять этот запрос (true = всем).
     */
    public function authorize(): bool
    {
        // Создавать и редактировать игры могут только авторизованные
        return auth()->check();
    }

    /**
     * Правила валидации полей формы.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:100'],
            'platform' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1950', 'max:'.date('Y')],
            'rating' => ['required', 'numeric', 'min:1', 'max:10'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Подписи полей на русском (для сообщений об ошибках).
     */
    public function attributes(): array
    {
        return [
            'title' => 'название',
            'genre' => 'жанр',
            'platform' => 'платформа',
            'year' => 'год выпуска',
            'rating' => 'рейтинг',
            'description' => 'описание',
            'image' => 'обложка',
        ];
    }

    /**
     * Сообщения об ошибках валидации на русском.
     */
    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно для заполнения.',
            'max' => 'Поле «:attribute» не должно превышать :max символов.',
            'min' => 'Значение поля «:attribute» должно быть не меньше :min.',
            'max.string' => 'Поле «:attribute» не должно превышать :max символов.',
            'year.min' => 'Год выпуска не может быть раньше 1950 года.',
            'year.max' => 'Год выпуска не может быть в будущем.',
            'rating.min' => 'Рейтинг должен быть не меньше 1.',
            'rating.max' => 'Рейтинг должен быть не больше 10.',
            'image.image' => 'Обложка должна быть изображением.',
            'image.mimes' => 'Обложка должна быть в формате JPG, JPEG, PNG или WebP.',
            'image.max' => 'Размер обложки не должен превышать 2 МБ.',
        ];
    }
}
