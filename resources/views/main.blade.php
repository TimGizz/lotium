@extends('layouts.app')

@section('content')
    <main class="main">

        <section class="auctions" id="auctions">
            <div class="container">
                <div class="auctions__header">
                    <div>
                        <h2>Актуальные лоты</h2>
                    </div>
                </div>

                @if ($auctions->isNotEmpty())
                    <div class="auctions__grid">
                        @foreach ($auctions as $auction)
                            <article class="auction-card">
                                <a href="{{ route('auction', $auction->id) }}" class="auction-card__image">
                                    @if ($auction->image)
                                        <img src="{{ asset('image/auctions/' . $auction->image) }}"
                                            alt="{{ $auction->title }}">
                                    @endif
                                    
                                    @if ($auction->user_id == auth()->id())
                                        <span class="auction-card__badge">
                                            Мой лот
                                        </span>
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

                    {{-- <div class="auctions__pagination">
                        {{ $auctions->links() }}
                    </div> --}}
                @else
                    <div class="auctions__empty">
                        <div class="auctions__empty-icon">⌕</div>
                        <h3>Пока нет активных лотов</h3>
                        <p>Загляни немного позже.</p>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection
