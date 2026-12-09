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

            <a href="{{ route('profile.lots', ['status' => 'completed']) }}"
            class="profile-lots__filter {{ request('status') === 'completed' ? 'profile-lots__filter--active' : '' }}">
                Завершённые
            </a>
        </div>

        <div class="profile-lots__list">

                

            @if ($auctions->isNotEmpty())
                    <div class="auctions__grid">
                        @foreach ($auctions as $auction)
                            <article class="auction-card">
                                <a href="{{ route('auction', $auction->id) }}" class="auction-card__image">
                                    @if ($auction->image)
                                        <img src="{{ asset('image/auctions/' . $auction->image) }}"
                                            alt="{{ $auction->title }}">
                                    @endif
                                </a>

                                <div class="auction-card__content">
                                    <a href="{{ route('auction', $auction->id) }}" class="auction-card__title">
                                        {{ $auction->title }}
                                    </a>

                                    <div class="auction-card__price">
                                        <span>Текущая цена</span>
                                        <strong>
                                            {{ number_format($auction->current_price, 0, ',', ' ') }} ₽
                                        </strong>
                                    </div>

                                    <div class="auction-card__footer">
                                        <div class="auction-card__time">
                                            <div class="fa-regular fa-clock">Осталось</div>
                                            <span class="auction-card__countdown"
                                                data-ends-at="{{ $auction->ends_at->toIso8601String() }}">
                                                {{ $auction->ends_at->setTimezone('Europe/Moscow')->format('d.m.Y H:i') }}
                                            </span>
                                        </div>

                                        <a href="{{ route('auction', $auction->id) }}" class="auction-card__arrow"
                                            aria-label="Перейти к лоту">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-arrow-right preview-icon">
                                                <path d="M5 12h14" />
                                                <path d="m12 5 7 7-7 7" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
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
                @endif

        </div>

        {{-- {{ $lots->links() }} --}}

    </div>
</div>
@endsection