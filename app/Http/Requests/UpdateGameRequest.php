<?php

namespace App\Http\Requests;

// UpdateGameRequest наследует правила, подписи и сообщения от StoreGameRequest
// и добавляет своё поле remove_image.
class UpdateGameRequest extends StoreGameRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }
}
