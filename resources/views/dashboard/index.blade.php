@extends('layouts.app')

@section('title', 'Главная')
@section('description', 'Ваши организации, сотрудники и общий список записей')

@section('content')
    @if (session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="hero">
        <div>
            <span class="eyebrow">Панель управления</span>
            <h1>Ваши организации и сотрудники</h1>
            <p>Сначала добавьте организацию, затем сотрудников, затем создайте график работы сотрудника.</p>
        </div>
    </section>

    <section class="card">
        <div class="section-header">
            <h2>Мои организации</h2>
            <a href="{{ route('businesses.create') }}" class="header-link">Добавить новую</a>
        </div>

        @if ($businesses->isEmpty())
            <p class="muted">У вас пока нет организаций. Нажмите «Добавить новую», чтобы начать.</p>
        @else
            <div class="list-table">
                @foreach ($businesses as $business)
                    <article class="list-row">
                        <div>
                            <strong>{{ $business->name }}</strong>
                            <p class="muted">{{ $business->address }}</p>
                        </div>
                        <div class="row-meta">
                            <span>{{ $business->specialists_count }} сотрудников</span>
                            <a href="{{ route('businesses.edit', $business) }}" class="header-link">Редактировать</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="grid">
        <article class="card">
            <h2>Общий список сотрудников</h2>
            @forelse ($specialists as $specialist)
                <div class="list-row">
                    <div>
                        <strong>{{ $specialist->name }}</strong>
                        <p class="muted">{{ $specialist->profession }} · {{ $specialist->business->name }}</p>
                    </div>
                    <a href="{{ route('schedules.create', $specialist) }}" class="header-link">График сотрудника</a>
                </div>
            @empty
                <p class="muted">Пока нет сотрудников.</p>
            @endforelse
        </article>

        <article class="card">
            <h2>Последние записи</h2>
            @forelse ($appointments as $appointment)
                <div class="list-row">
                    <div>
                        <strong>{{ $appointment->appointment_date?->format('d.m.Y') }} {{ substr($appointment->appointment_time, 0, 5) }}</strong>
                        <p class="muted">{{ $appointment->client_name }} · {{ $appointment->specialist->name }}</p>
                    </div>
                    <span class="muted">{{ $appointment->business->name }}</span>
                </div>
            @empty
                <p class="muted">Записей пока нет.</p>
            @endforelse
        </article>
    </section>
@endsection
