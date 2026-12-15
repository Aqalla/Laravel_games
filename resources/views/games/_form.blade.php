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

<div class="form-group">
    <label for="image">Обложка</label>

    {{-- Текущая обложка при редактировании --}}
    @isset($game)
        @if ($game->image)
            <div class="current-cover">
                <img src="{{ asset('storage/' . $game->image) }}" alt="Текущая обложка">
            </div>
        @endif
    @endisset

    <input type="file" id="image" name="image" accept="image/*"
           class="input @error('image') input-error @enderror">
    @error('image')<p class="error-text">{{ $message }}</p>@enderror
    <p class="muted">JPG, PNG или WebP, до 2 МБ.</p>

    {{-- Живое превью выбранного файла --}}
    <img id="image-preview" class="image-preview" alt="Предпросмотр обложки" hidden>

    {{-- Чекбокс удаления текущей обложки (только при редактировании) --}}
    @isset($game)
        @if ($game->image)
            <label class="form-checkbox">
                <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))>
                Удалить обложку
            </label>
        @endif
    @endisset
</div>

<script>
    // Живое превью выбранного изображения обложки
    (function () {
        const input = document.getElementById('image');
        const preview = document.getElementById('image-preview');
        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) {
                preview.hidden = true;
                preview.removeAttribute('src');
                return;
            }
            preview.src = URL.createObjectURL(file);
            preview.hidden = false;
        });
    })();
</script>
