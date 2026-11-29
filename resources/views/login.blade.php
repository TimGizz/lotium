
@extends('layouts.app')

@section('title', 'Регистрация — LOTIUM')

@section('content')
    <section class="register">
        <div class="register__card">

            <div class="register__heading">
                <h1>Создать аккаунт</h1>
            </div>

            <form action="{{ route('login') }}" method="POST" class="register__form">
                @csrf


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

                <button type="submit" class="register__submit">
                    Войти в аккаунт
                </button>
            </form>

            <div class="register__footer">
                нет аккаунта?
                <a href="{{ route('register') }}">Регистрация</a>
            </div>

        </div>
    </section>
@endsection
