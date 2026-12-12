{{--
    Общая форма полей игры.
    Используется и в create, и в edit:
    - на create $game пустой → old() подставит значения или пустоту
    - на edit $game заполнен → подставляем его данные
--}}

<div class="form-group">
    <label for="title">Название *</label>
    <input type="text" id="title" name="title" class="input @error('title') input-error @enderror"
           value="{{ old('title', $game->title ?? '') }}" required>
    @error('title')<p class="error-text">{{ $message }}</p>@enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label for="genre">Жанр *</label>
        <input type="text" id="genre" name="genre" class="input @error('genre') input-error @enderror"
               value="{{ old('genre', $game->genre ?? '') }}"
               placeholder="Например: RPG, Шутер, Головоломка" required>
        @error('genre')<p class="error-text">{{ $message }}</p>@enderror
    </div>

    <div class="form-group">
        <label for="platform">Платформа *</label>
        <input type="text" id="platform" name="platform" class="input @error('platform') input-error @enderror"
               value="{{ old('platform', $game->platform ?? '') }}"
               placeholder="Например: PC, PS5, Xbox" required>
        @error('platform')<p class="error-text">{{ $message }}</p>@enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="year">Год выпуска *</label>
        <input type="number" id="year" name="year" class="input @error('year') input-error @enderror"
               value="{{ old('year', $game->year ?? '') }}" min="1950" max="{{ date('Y') }}" required>
        @error('year')<p class="error-text">{{ $message }}</p>@enderror
    </div>

    <div class="form-group">
        <label for="rating">Рейтинг (1–10) *</label>
        <input type="number" id="rating" name="rating" class="input @error('rating') input-error @enderror"
               value="{{ old('rating', $game->rating ?? '') }}" min="1" max="10" step="0.1" required>
        @error('rating')<p class="error-text">{{ $message }}</p>@enderror
    </div>
</div>

<div class="form-group">
    <label for="description">Описание</label>
    <textarea id="description" name="description" rows="5"
              class="input @error('description') input-error @enderror"
              placeholder="Пара слов об игре…">{{ old('description', $game->description ?? '') }}</textarea>
    @error('description')<p class="error-text">{{ $message }}</p>@enderror
</div>
