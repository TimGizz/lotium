
@extends('layouts.app')

@section('content')
    <section class="register">
        <div class="register__card">

            <div class="register__heading">
                <h1>Создать аккаунт</h1>
            </div>

            <form action="{{ route('register') }}" method="POST" class="register__form">
                @csrf

                <div class="form-group">
                    <label for="name">Имя</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Введите ваше имя"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                    >
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="username">Имя пользователя</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Придумайте username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                    >
                    @error('username')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Номер телефона</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="+7 (999) 123-45-67"
                        value="{{ old('phone') }}"
                        autocomplete="tel"
                    >
                    @error('phone')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Электронная почта</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="example@mail.com"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Минимум 8 символов"
                        autocomplete="new-password"
                        required
                    >
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Повторите пароль</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Введите пароль ещё раз"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="register__submit">
                    Создать аккаунт
                </button>
            </form>

            <div class="register__footer">
                Уже есть аккаунт?
                <a href="{{ route('login') }}">Войти</a>
            </div>

        </div>
    </section>
@endsection
