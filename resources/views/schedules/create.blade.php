@extends('layouts.app')

@section('title', 'График сотрудника')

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
        <h2>График сотрудника: {{ $specialist->name }}</h2>
        <p class="muted">{{ $specialist->profession }} · {{ $specialist->business->name }}</p>

        <form method="POST" action="{{ route('schedules.store', $specialist) }}" class="form-stack">
            @include('schedules._form', ['submitLabel' => 'Создать новый график'])
        </form>
    </section>

    <section class="card">
        <h2>История графиков</h2>
        @forelse ($profiles as $profile)
            @php
                $days = $profile->workDays->keyBy('day_of_week');
            @endphp
            <article class="schedule-history">
                <p>
                    <strong>Период:</strong>
                    {{ $profile->starts_on?->format('d.m.Y') }}
                    —
                    {{ $profile->ends_on?->format('d.m.Y') ?? 'по настоящее время' }}
                    @if ($profile->archived_at)
                        <span class="muted">(архив)</span>
                    @endif
                </p>
                <div class="history-days">
                    @foreach ($weekDays as $dayIndex => $dayLabel)
                        @php
                            $day = $days->get($dayIndex);
                        @endphp
                        <p class="muted">
                            {{ $dayLabel }}:
                            @if ($day && $day->is_active)
                                {{ substr($day->start_time, 0, 5) }}–{{ substr($day->end_time, 0, 5) }}
                            @else
                                выходной
                            @endif
                        </p>
                    @endforeach
                </div>
            </article>
        @empty
            <p class="muted">История графиков пока пустая.</p>
        @endforelse
    </section>
@endsection
