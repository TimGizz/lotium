<header class="header">
    <div class="header__container">

        <a href="{{ url('/') }}" class="header__logo">
            <span class="header__logo-icon">L</span>
            <span class="header__logo-text">LOTIUM</span>
        </a>

        <div class="header__actions">

            @auth
                <a href="{{ url('/wallet') }}" class="header__balance">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-credit-card preview-icon">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <line x1="2" x2="22" y1="10" y2="10" />
                        <path d="M6 14h2" />
                    </svg>

                    <span>{{ number_format((float) $balance, 2, ',', ' ') }} ₽</span>
                </a>

                <a href="{{ route('profile.main') }}" class="header__profile" aria-label="Перейти в профиль">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-user-round preview-icon">
                        <circle cx="12" cy="8" r="5" />
                        <path d="M20 21a8 8 0 0 0-16 0" />
                    </svg>

                </a>
            @else
                <a href="{{ route('login') }}" class="header__login">
                    Войти
                </a>
            @endauth

        </div>

    </div>
</header>
