@extends('layouts.app')

@section('title', 'Сотрудники')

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

    <section class="card">
        <div class="section-header">
            <h2>Сотрудники</h2>
            <a href="{{ route('specialists.create') }}" class="header-link">Добавить сотрудника</a>
        </div>

        @forelse ($specialists as $specialist)
            <article class="list-row">
                <div>
                    <strong>{{ $specialist->name }}</strong>
                    <p class="muted">
                        {{ $specialist->profession }} · {{ $specialist->business->name }} · интервал {{ $specialist->appointment_interval_minutes }} мин
                    </p>
                </div>
                <div class="row-actions">
                    <a href="{{ route('schedules.create', $specialist) }}" class="header-link">График сотрудника</a>
                    <a href="{{ route('specialists.edit', $specialist) }}" class="header-link">Редактировать</a>
                    <form method="POST" action="{{ route('specialists.destroy', $specialist) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger-btn">Удалить</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="muted">Пока нет сотрудников.</p>
        @endforelse

        {{ $specialists->links() }}
    </section>
@endsection
