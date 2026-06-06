@extends('layouts.app')

@section('title', 'Система записи')
@section('description', 'Регистрация бизнеса, график мастеров и онлайн-запись клиентов')

@section('content')
    <section class="hero">
        <div>
            <span class="eyebrow">MVP записи</span>
            <h1>Запись для бьюти- и сервисных мастеров</h1>
            <p>Добавьте бизнес, настройте график специалистов и принимайте клиентов в свободные слоты.</p>
        </div>
    </section>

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

    <section class="grid">
        <article class="card">
            <h2>1. Зарегистрировать бизнес</h2>
            <form method="POST" action="{{ route('businesses.store') }}" class="form-stack">
                @csrf
                <label>
                    Название бизнеса
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </label>
                <label>
                    Владелец
                    <input type="text" name="owner_name" value="{{ old('owner_name') }}" required>
                </label>
                <label>
                    Телефон
                    <input type="text" name="phone" value="{{ old('phone') }}" required>
                </label>
                <label>
                    Описание
                    <textarea name="description" rows="3">{{ old('description') }}</textarea>
                </label>
                <button type="submit">Сохранить бизнес</button>
            </form>
        </article>

        <article class="card">
            <h2>2. Добавить мастера</h2>
            <form method="POST" action="{{ route('specialists.store') }}" class="form-stack">
                @csrf
                <label>
                    Бизнес
                    <select name="business_id" required>
                        <option value="">Выберите бизнес</option>
                        @foreach ($businesses as $business)
                            <option value="{{ $business->id }}">{{ $business->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Имя мастера
                    <input type="text" name="name" required>
                </label>
                <label>
                    Специализация
                    <input type="text" name="profession" placeholder="Маникюр, парикмахер, барбер..." required>
                </label>
                <label>
                    Интервал записи (мин)
                    <input type="number" name="appointment_interval_minutes" min="10" max="240" value="60" required>
                </label>
                <button type="submit">Добавить мастера</button>
            </form>
        </article>
    </section>

    <section class="card">
        <h2>3. График мастеров</h2>
        @forelse ($businesses as $business)
            <div class="business-block">
                <h3>{{ $business->name }}</h3>
                @forelse ($business->specialists as $specialist)
                    @php
                        $schedule = $specialist->workDays->keyBy('day_of_week');
                    @endphp
                    <form method="POST" action="{{ route('specialists.schedule.store', $specialist->id) }}" class="schedule-form">
                        @csrf
                        <div class="schedule-header">
                            <strong>{{ $specialist->name }}</strong>
                            <span>{{ $specialist->profession }} · {{ $specialist->appointment_interval_minutes }} мин</span>
                        </div>
                        <div class="week-grid">
                            @foreach ($weekDays as $dayIndex => $dayLabel)
                                @php
                                    $day = $schedule->get($dayIndex);
                                @endphp
                                <div class="day-row">
                                    <label class="checkbox">
                                        <input type="checkbox" name="active[{{ $dayIndex }}]" {{ $day?->is_active ? 'checked' : '' }}>
                                        <span>{{ $dayLabel }}</span>
                                    </label>
                                    <input type="time" name="start[{{ $dayIndex }}]" value="{{ $day?->start_time ? substr($day->start_time, 0, 5) : '09:00' }}" required>
                                    <input type="time" name="end[{{ $dayIndex }}]" value="{{ $day?->end_time ? substr($day->end_time, 0, 5) : '18:00' }}" required>
                                </div>
                            @endforeach
                        </div>
                        <button type="submit">Сохранить график</button>
                    </form>
                @empty
                    <p class="muted">Пока нет мастеров в этом бизнесе.</p>
                @endforelse
            </div>
        @empty
            <p class="muted">Сначала добавьте бизнес и мастера.</p>
        @endforelse
    </section>

    <section class="card">
        <h2>4. Запись клиента</h2>
        <form method="GET" action="{{ route('booking.index') }}" class="slots-filter">
            <label>
                Мастер
                <select name="specialist_id" required>
                    <option value="">Выберите мастера</option>
                    @foreach ($specialists as $specialist)
                        <option value="{{ $specialist->id }}" @selected((string) $selectedSpecialistId === (string) $specialist->id)>
                            {{ $specialist->name }} · {{ $specialist->business->name }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                Дата
                <input type="date" name="date" value="{{ $selectedDate }}" required>
            </label>
            <button type="submit">Показать свободные слоты</button>
        </form>

        @if ($selectedSpecialistId && $selectedDate)
            <div class="slots-wrap">
                @forelse ($availableSlots as $slot)
                    <span class="slot">{{ $slot }}</span>
                @empty
                    <p class="muted">На выбранную дату нет свободных слотов.</p>
                @endforelse
            </div>
        @endif

        <form method="POST" action="{{ route('appointments.store') }}" class="form-stack">
            @csrf
            <label>
                Мастер
                <select name="specialist_id" required>
                    <option value="">Выберите мастера</option>
                    @foreach ($specialists as $specialist)
                        <option value="{{ $specialist->id }}" @selected(old('specialist_id') == $specialist->id)>
                            {{ $specialist->name }} · {{ $specialist->business->name }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                Дата
                <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" required>
            </label>
            <label>
                Время
                <input type="time" name="appointment_time" value="{{ old('appointment_time') }}" required>
            </label>
            <label>
                Имя клиента
                <input type="text" name="client_name" value="{{ old('client_name') }}" required>
            </label>
            <label>
                Телефон клиента
                <input type="text" name="client_phone" value="{{ old('client_phone') }}" required>
            </label>
            <button type="submit">Создать запись</button>
        </form>
    </section>
@endsection
