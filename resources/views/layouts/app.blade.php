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
