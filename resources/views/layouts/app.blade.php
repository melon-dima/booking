<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', 'Система онлайн-записи для бизнеса')">
    <title>@yield('title', 'Система записи')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('booking.index') }}" aria-label="Система записи, на главную">
                <span class="brand-mark" aria-hidden="true">BK</span>
                <span>Booking System</span>
            </a>

            <div class="header-actions">
                @auth
                    <nav class="top-nav" aria-label="Основная навигация">
                        <a href="{{ route('booking.index') }}" class="header-link">Главная</a>
                        <a href="{{ route('businesses.index') }}" class="header-link">Организации</a>
                        <a href="{{ route('specialists.index') }}" class="header-link">Сотрудники</a>
                        <a href="{{ route('schedules.index') }}" class="header-link">Графики</a>
                    </nav>
                    <span class="muted">Привет, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="header-btn">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="header-link">Войти</a>
                    <a href="{{ route('register') }}" class="header-link">Регистрация</a>
                @endauth
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer>
            <a class="brand footer-brand" href="{{ route('booking.index') }}">
                <span class="brand-mark" aria-hidden="true">BK</span>
                <span>Booking System</span>
            </a>
            <p>Онлайн-запись для мастеров и клиентов</p>
            <span>© {{ date('Y') }}</span>
        </footer>
    </div>
</body>
</html>
