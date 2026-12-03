@extends("layouts.app")

@section("content")

<div class="lot-create">

    <div class="lot-create__header">
        <h1 class="lot-create__title">Создание лота</h1>
        <p class="lot-create__description">
            Заполните информацию о товаре, чтобы выставить его на аукцион.
        </p>
    </div>

    <form
        action="{{ route('profile.lots.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="lot-create__form"
    >
        @csrf

        {{-- Основная информация --}}
        <section class="lot-create__section">
            <h2 class="lot-create__section-title">
                Основная информация
            </h2>

            <div class="lot-create__field">
                <label for="title">Название лота</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Например, Apple iPhone 15 Pro"
                    maxlength="255"
                    {{-- required --}}
                >

                @error('title')
                    <span class="lot-create__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="lot-create__field">
                <label for="description">Описание</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Расскажите подробнее о товаре..."
                    required
                >{{ old('description') }}</textarea>

                @error('description')
                    <span class="lot-create__error">{{ $message }}</span>
                @enderror
            </div>

            {{-- <div class="lot-create__field">
                <label for="category_id">Категория</label>

                <select id="category_id" name="category_id" required>
                    <option value="">Выберите категорию</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <span class="lot-create__error">{{ $message }}</span>
                @enderror
            </div> --}}
        </section>

        {{-- Фотографии --}}
        <section class="lot-create__section">
            <h2 class="lot-create__section-title">
                Фотографии
            </h2>

            <div class="lot-create__field">
                <label for="image">Изображения товара (JPG, PNG, WEBP, GIF)</label>

                {{-- <label for="images" class="lot-create__upload">
                    <i class="fa-solid fa-cloud-arrow-up"></i>

                    <span>Нажмите, чтобы выбрать фотографию</span>

                    <small>JPG, PNG, WEBP, GIF</small>
                </label> --}}

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    {{-- hidden --}}
                >

                @error('image')
                    <span class="lot-create__error">{{ $message }}</span>
                @enderror

                @error('image.*')
                    <span class="lot-create__error">{{ $message }}</span>
                @enderror
            </div>
        </section>

        {{-- Параметры аукциона --}}
        <section class="lot-create__section">
            <h2 class="lot-create__section-title">
                Параметры аукциона
            </h2>

            <div class="lot-create__field">
                <label for="starting_price">Начальная цена</label>

                <div class="lot-create__input-wrapper">
                    <input
                        type="number"
                        id="starting_price"
                        name="starting_price"
                        value="{{ old('starting_price') }}"
                        placeholder="0"
                        min="1"
                        step="0.01"
                        required
                    >
                    <span>₽</span>
                </div>

                @error('starting_price')
                    <span class="lot-create__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="lot-create__field">
                <label for="min_bid_steps">Шаг ставки</label>

                <div class="lot-create__input-wrapper">
                    <input
                        type="number"
                        id="min_bid_steps"
                        name="min_bid_steps"
                        value="{{ old('min_bid_steps') }}"
                        placeholder="100"
                        min="1"
                        step="0.01"
                        required
                    >
                    <span>₽</span>
                </div>

                @error('min_bid_steps')
                    <span class="lot-create__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="lot-create__field">
                <label for="ends_at">Дата и время окончания(по мск)</label>

                <input
                    type="datetime-local"
                    id="ends_at"
                    name="ends_at"
                    value="{{ old('ends_at') }}"
                    min="{{ now()->format('Y-m-d\TH:i') }}"
                    required
                >

                @error('ends_at')
                    <span class="lot-create__error">{{ $message }}</span>
                @enderror
            </div>
        </section>

        <div class="lot-create__actions">
            <a href="{{ route('profile.lots') }}" class="lot-create__cancel">
                Отмена
            </a>

            <button type="submit" class="lot-create__submit">
                Опубликовать лот
            </button>
        </div>

    </form>
</div>  
@endsection