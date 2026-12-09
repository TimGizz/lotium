@extends('layouts.app')

@section('content')
<main class="auction-page">
    <div class="container">

        {{-- Навигация --}}
        <div class="auction-breadcrumbs">
            <a href="{{ route('main') }}">Главная</a>
            <span>/</span>
            <span>{{ $auction->title }}</span>
        </div>

        {{-- Основная информация --}}
        <section class="auction-main">

            {{-- Левая колонка --}}
            <div class="auction-info">

                <div class="auction-image">
                    <img
                        src="{{ asset('image/auctions/' . $auction->image) }}"
                        alt="{{ $auction->title }}"
                    >
                </div>

                <div class="auction-description">
                    <h1>{{ $auction->title }}</h1>

                    <div class="auction-description__meta">
                        <span>
                            Лот №{{ $auction->id }}
                        </span>

                        <span>
                            Создан {{ $auction->created_at->format('d.m.Y') }}
                        </span>
                    </div>

                    <div class="auction-description__text">
                        <h2>Описание</h2>
                        <p>{{ $auction->description }}</p>
                    </div>

                    <div class="auction-seller">
                        @if ($auction->seller_avatar)
                            <img class="auction-seller__avatar" src="https://avatars.mds.yandex.net/i?id=47fa0474aa5a9f7ec0eb200d44c32d1f_l-4557823-images-thumbs&n=13" alt="">
                        @else
                            <div class="auction-seller__avatar">
                                {{ mb_substr($auction->seller_name, 0, 1) }}
                            </div>
                        @endif

                        <div>
                            <span>Продавец</span>
                            <strong>{{ $auction->seller_name }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Правая колонка --}}
            <aside class="auction-sidebar">

                <div class="auction-trading">
                    
                    @if ($auction->status == "active")
                        <div class="auction-trading__status">
                            <span class="status-dot"></span>
                            Аукцион активен
                        </div>
                    @endif

                    <div class="auction-countdown">
                        <span>До окончания торгов</span>

                        <strong
                            class="auction-card__countdown"
                            data-ends-at="{{ $auction->ends_at->toIso8601String() }}"
                        >
                            Загрузка...
                        </strong>
                    </div>

                    <div class="auction-price">
                        <span>Текущая цена</span>

                        <strong>
                            {{ number_format($auction->current_price, 0, ',', ' ') }}
                            ₽
                        </strong>

                        <span>
                            Начальная цена:
                            {{ number_format($auction->starting_price, 0, ',', ' ') }} ₽
                        </span>
                    </div>

                    @if(auth()->id() !== $auction->user_id)
                        <form
                            {{-- action="{{ route('auctions.bid', $auction->id) }}" --}}
                            method="POST"
                            class="auction-bid-form"
                        >
                            @csrf

                            <label for="bid_amount">
                                Ваша ставка
                            </label>

                            <input
                                type="number"
                                name="amount"
                                id="bid_amount"
                                min="{{ $auction->current_price + $auction->min_bid_steps }}"
                                step="{{ $auction->min_bid_steps }}"
                                placeholder="Введите сумму"
                                required
                            >

                            <span class="auction-bid-form__hint">
                                Минимальная ставка:
                                {{ number_format(
                                    $auction->current_price + $auction->min_bid_steps,
                                    0, ',', ' '
                                ) }} ₽
                            </span>

                            <button type="submit">
                                Сделать ставку
                            </button>
                        </form>
                    @else
                        <div class="auction-owner">
                            <span>Это ваш лот</span>

                            <a>
                                Редактировать лот
                            </a>

                            <form
                                {{-- action="{{ route('auctions.destroy', $auction->id) }}" --}}
                                method="POST"
                                onsubmit="return confirm('Удалить этот лот?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Удалить лот
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            </aside>

        </section>

        {{-- История ставок --}}
        <section class="auction-bids">

            <div class="auction-bids__header">
                <div>
                    <h2>История ставок</h2>
                    <p>Все предложения участников торгов</p>
                </div>

                <span>{{ count($bids) }} ставок</span>
            </div>

            @forelse($bids as $bid)
                <div class="auction-bid-item">
                    <div class="auction-bid-item__user">

                        @if ($bid->user_avatar)
                            <img class="auction-bid-item__avatar" src="https://i.pinimg.com/1200x/d4/52/09/d45209e423913a57bf2302fcb73336b9.jpg" alt="">
                        @else
                            <div class="auction-bid-item__avatar">
                                {{ mb_substr($bid->user_name, 0, 1) }}
                            </div>
                        @endif
                        

                        <div>
                            <strong>{{ $bid->user_name }}</strong>
                            <span>{{ $bid->created_at->format('d.m.Y в H:i') }}</span>
                        </div>
                    </div>

                    <strong class="auction-bid-item__amount">
                        {{ number_format($bid->amount, 0, ',', ' ') }} ₽
                    </strong>
                </div>
            @empty
                <div class="auction-bids__empty">
                    <p>Пока никто не сделал ставку.</p>
                </div>
            @endforelse

        </section>

    </div>
</main>
@endsection
