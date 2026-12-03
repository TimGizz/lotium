
<aside class="profile-sidebar {{ request()->routeIs('profile.main') ? 'profile-sidebar--active' : '' }}">
    <div class="profile-sidebar__header">
        <span class="profile-sidebar__title">Тимур</span>
        <span class="profile-sidebar__subtitle">1 234,56 ₽</span>
    </div>

    <nav class="profile-sidebar__nav">
        <a
            href="{{ route('profile.main') }}"
            class="profile-sidebar__link {{ request()->routeIs('profile.main') ? 'profile-sidebar__link--active' : '' }}"
        >
            <i class="fa-solid fa-gavel"></i>
            <span>Главная</span>
        </a>

        <a
            href="{{ route('profile.wallet') }}"
            class="profile-sidebar__link {{ request()->routeIs('profile.wallet') ? 'profile-sidebar__link--active' : '' }}"
        >
            <i class="fa-solid fa-wallet"></i>
            <span>Кошелёк</span>
        </a>

        <a
            href="{{ route('profile.lots') }}"
            class="profile-sidebar__link {{ request()->routeIs('profile.lots') ? 'profile-sidebar__link--active' : '' }}"
        >
            <i class="fa-solid fa-gavel"></i>
            <span>Мои лоты</span>
        </a>

        <a
            href="{{ route('profile.bids') }}"
            class="profile-sidebar__link {{ request()->routeIs('profile.bids') ? 'profile-sidebar__link--active' : '' }}"
        >
            <i class="fa-solid fa-gavel"></i>
            <span>Мои ставки</span>
        </a>


        <a
            href="{{ route('profile.information') }}"
            class="profile-sidebar__link {{ request()->routeIs('profile.information') ? 'profile-sidebar__link--active' : '' }}"
        >
            <i class="fa-solid fa-user"></i>
            <span>Данные профиля</span>
        </a>

        <button
            href="{{ route('profile.information') }}"
            class="profile-sidebar__link"
        >
            <i class="fa-solid fa-user"></i>
            <span>Выход</span>
        </button>
    </nav>

    @if (auth()->user()?->role === 'admin')
        <div class="profile-sidebar__footer">
            <a href="{{ route('admin.index') }}" class="profile-sidebar__link">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Админ-панель</span>
            </a>
        </div>
    @endif
</aside>
