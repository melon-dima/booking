@extends('layouts.app')

@section('title', 'Регистрация')
@section('description', 'Создание аккаунта в системе онлайн-записи')

@section('content')
    <section class="card auth-card">
        <h2>Регистрация</h2>

        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="form-stack">
            @csrf
            <label>
                Имя
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>

            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>

            <label>
                Пароль
                <input type="password" name="password" required>
            </label>

            <label>
                Подтверждение пароля
                <input type="password" name="password_confirmation" required>
            </label>

            <button type="submit">Создать аккаунт</button>
        </form>

        <p class="muted auth-help">
            Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
        </p>
    </section>
@endsection
