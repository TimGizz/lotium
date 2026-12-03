@extends("layouts.app")

@section("content")
<div class="profile-layout">
    <x-sidebar />

    <div class="profile-lots">

        <div class="profile-lots__header">
            <div>
                <h1 class="profile-lots__title">Мои лоты</h1>
                <p class="profile-lots__description">
                    Управляйте своими аукционами
                </p>
            </div>

            <a href="{{ route('profile.lots.create') }}" class="profile-lots__create">
                <i class="fa-solid fa-plus"></i>
                Создать лот
            </a>
        </div>

        <div class="profile-lots__filters">
            <a href="{{ route('profile.lots') }}"
            class="profile-lots__filter {{ !request('status') ? 'profile-lots__filter--active' : '' }}">
                Все лоты
            </a>

            <a href="{{ route('profile.lots', ['status' => 'active']) }}"
            class="profile-lots__filter {{ request('status') === 'active' ? 'profile-lots__filter--active' : '' }}">
                Активные
            </a>

            <a href="{{ route('profile.lots', ['status' => 'finished']) }}"
            class="profile-lots__filter {{ request('status') === 'finished' ? 'profile-lots__filter--active' : '' }}">
                Завершённые
            </a>
        </div>

        <div class="profile-lots__list">

            @forelse ([] as $lot)

                <article class="profile-lot">
                    <div class="profile-lot__image">
                        {{-- Изображение лота --}}
                    </div>

                    <div class="profile-lot__info">
                        <h2 class="profile-lot__name">
                            {{ $lot->title }}
                        </h2>

                        <span class="profile-lot__status
                            {{ $lot->is_active ? 'profile-lot__status--active' : 'profile-lot__status--finished' }}">
                            {{ $lot->is_active ? 'Активен' : 'Завершён' }}
                        </span>

                        <div class="profile-lot__price">
                            <span>Текущая цена</span>
                            <strong>
                                {{ number_format((float) $lot->current_price, 0, ',', ' ') }} ₽
                            </strong>
                        </div>

                        <span class="profile-lot__time">
                            @if ($lot->is_active)
                                Окончание:
                                {{ $lot->ends_at->format('d.m.Y H:i') }}
                            @else
                                Аукцион завершён
                            @endif
                        </span>
                    </div>

                    <div class="profile-lot__actions">
                        {{-- Позже добавим переход к странице лота --}}
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>
                </article>

            @empty

                <div class="profile-lots__empty">
                    <i class="fa-solid fa-box-open"></i>

                    <h2>У вас пока нет лотов</h2>

                    <p>
                        Создайте свой первый лот и начните участвовать
                        в аукционах LOTIUM.
                    </p>

                    <a href="{{ url('lots.create') }}" class="profile-lots__create">
                        <i class="fa-solid fa-plus"></i>
                        Создать лот
                    </a>
                </div>

            @endforelse

        </div>

        {{-- {{ $lots->links() }} --}}

    </div>
</div>
@endsection