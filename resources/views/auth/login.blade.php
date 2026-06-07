@extends('layouts.app')

@section('title', 'Вход')
@section('description', 'Авторизация в системе онлайн-записи')

@section('content')
    <section class="card auth-card">
        <h2>Вход в систему</h2>

        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="form-stack">
            @csrf
            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>

            <label>
                Пароль
                <input type="password" name="password" required>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1">
                <span>Запомнить меня</span>
            </label>

            <button type="submit">Войти</button>
        </form>

        <p class="muted auth-help">
            Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
        </p>
    </section>
@endsection
