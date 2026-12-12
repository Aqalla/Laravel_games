<?php

namespace App\Http\Requests;

// UpdateGameRequest почти совпадает со StoreGameRequest —
// просто наследуемся от него, чтобы не дублировать правила.
class UpdateGameRequest extends StoreGameRequest
{
    // Правила, подписи и сообщения наследуются автоматически.
}
