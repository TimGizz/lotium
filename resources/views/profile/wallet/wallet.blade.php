@extends('layouts.app')

@section('content')
    <main class="profile-page">
        <div class="container">

            <div class="profile-layout">


                <x-sidebar />


                <section class="wallet-content">

                    <div class="wallet-header">
                        <div>
                            <h1>Кошелёк</h1>
                            <p>Управление балансом и финансовыми операциями</p>
                        </div>
                    </div>


                    <div class="wallet-balance">
                        <div class="wallet-balance__info">
                            <span>Текущий баланс</span>

                            <strong id="balance">{{ number_format($wallet->balance, 2, ',', ' ') }} ₽</strong>
                        </div>

                        <div class="wallet-balance__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-russian-ruble preview-icon">
                                <path d="M4 16h6" />
                                <path d="M7 20V5a1 1 0 0 1 1-1h6a4 4 0 0 1 0 8H4" />
                            </svg>
                        </div>
                    </div>


                    <div class="wallet-operations">


                        <div class="wallet-operation">
                            <div class="wallet-operation__header">
                                {{-- <div class="wallet-operation__icon deposit">
                                +
                            </div> --}}

                                <div>
                                    <h2>Пополнение</h2>
                                    <p>Добавить средства на баланс</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('profile.wallet.deposit') }}">
                                @csrf
                                <label for="deposit_amount">
                                    Сумма пополнения
                                </label>

                                <div class="wallet-input">
                                    <input type="number" id="deposit_amount" name="deposit_amount"
                                        value="{{ old('deposit_amount') }}" placeholder="Введите сумму" step="0.01"
                                        min="1">
                                    <span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-russian-ruble preview-icon">
                                            <path d="M4 16h6" />
                                            <path d="M7 20V5a1 1 0 0 1 1-1h6a4 4 0 0 1 0 8H4" />
                                        </svg>
                                    </span>
                                </div>
                                @error('deposit_amount')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror

                                <button type="submit">
                                    Пополнить баланс
                                </button>
                            </form>
                        </div>


                        <div class="wallet-operation">
                            <div class="wallet-operation__header">
                                {{-- <div class="wallet-operation__icon withdraw">
                                −
                            </div> --}}

                                <div>
                                    <h2>Вывод средств</h2>
                                    <p>Снять деньги с баланса</p>
                                </div>

                                <button id="withdraw_all">
                                    Вывести все средства
                                </button>
                            </div>

                            <form method="POST" action="{{ route('profile.wallet.withdraw') }}">
                                @csrf
                                <label for="withdraw_amount">
                                    Сумма вывода
                                </label>

                                <div class="wallet-input">
                                    <input type="number" id="withdraw_amount" name="withdraw_amount"
                                        value="{{ old('withdraw_amount') }}" placeholder="Введите сумму" min="1"
                                        step="0.01">

                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-russian-ruble preview-icon">
                                            <path d="M4 16h6" />
                                            <path d="M7 20V5a1 1 0 0 1 1-1h6a4 4 0 0 1 0 8H4" />
                                        </svg>
                                    </span>

                                </div>
                                @error('withdraw_amount')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror

                                <button type="submit">
                                    Вывести средства
                                </button>
                            </form>
                        </div>

                    </div>

                    <div class="wallet-history">
                        @if ($transactions->isNotEmpty())
                            <div class="wallet-history__header">
                                <div>
                                    <h2>История операций</h2>
                                    <p>Последние операции с вашим балансом</p>
                                </div>
                            </div>

                            <div class="wallet-history__list">

                                @foreach ($transactions as $transaction)
                                    <div class="wallet-transaction">
                                        @if ($transaction->type == 'deposit')
                                            <div class="wallet-transaction__icon deposit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-plus preview-icon">
                                                    <path d="M5 12h14" />
                                                    <path d="M12 5v14" />
                                                </svg>
                                            </div>
                                        @elseif($transaction->type == 'withdraw')
                                            <div class="wallet-transaction__icon withdraw">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-minus preview-icon">
                                                    <path d="M5 12h14" />
                                                </svg>
                                            </div>
                                        @endif

                                        <div class="wallet-transaction__info">
                                            <strong>{{ $transaction->description }}</strong>
                                            <span>{{ $transaction->created_at->setTimezone(auth()->user()->timezone ?? 'Europe/Moscow')->locale('ru')->translatedFormat('d F Y, H:i') }}</span>
                                        </div>

                                        @if ($transaction->type == 'deposit')
                                            <div class="wallet-transaction__amount deposit">
                                                +{{ number_format($transaction->amount,2 ,","," ") }} ₽
                                            </div>
                                        @elseif($transaction->type == 'withdraw')
                                            <div class="wallet-transaction__amount withdraw">
                                                −{{ number_format($transaction->amount,2 ,","," ") }} ₽
                                            </div>
                                        @endif
                                    </div>
                                @endforeach

                                {{-- <div class="wallet-transaction">
                                    <div class="wallet-transaction__icon deposit">
                                        +
                                    </div>

                                    <div class="wallet-transaction__info">
                                        <strong>Пополнение баланса</strong>
                                        <span>14.12.2026, 18:42</span>
                                    </div>

                                    <div class="wallet-transaction__amount deposit">
                                        +5 000 ₽
                                    </div>
                                </div>

                                
                                <div class="wallet-transaction">
                                    <div class="wallet-transaction__icon withdraw">
                                        −
                                    </div>

                                    <div class="wallet-transaction__info">
                                        <strong>Вывод средств</strong>
                                        <span>12.12.2026, 14:20</span>
                                    </div>

                                    <div class="wallet-transaction__amount withdraw">
                                        −2 000 ₽
                                    </div>
                                </div>

                                
                                <div class="wallet-transaction">
                                    <div class="wallet-transaction__icon bid">
                                        ↗
                                    </div>

                                    <div class="wallet-transaction__info">
                                        <strong>Ставка на лот #124</strong>
                                        <span>10.12.2026, 20:15</span>
                                    </div>

                                    <div class="wallet-transaction__amount withdraw">
                                        −1 500 ₽
                                    </div>
                                </div>

                                
                                <div class="wallet-transaction">
                                    <div class="wallet-transaction__icon deposit">
                                        +
                                    </div>

                                    <div class="wallet-transaction__info">
                                        <strong>Пополнение баланса</strong>
                                        <span>08.12.2026, 11:30</span>
                                    </div>

                                    <div class="wallet-transaction__amount deposit">
                                        +10 000 ₽
                                    </div>
                                </div> --}}

                            </div>
                        @else
                            <div class="wallet-history__empty">
                                <h3>Пока нет операций</h3>

                                <p>
                                    Здесь будет отображаться история ваших операций.
                                </p>
                            </div>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection
