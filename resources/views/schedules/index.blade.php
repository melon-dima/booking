@extends('layouts.app')

@section('title', 'Графики')

@section('content')
    <section class="card">
        <h2>Общий график сотрудников</h2>

        @forelse ($profiles as $profile)
            <article class="list-row">
                <div>
                    <strong>{{ $profile->specialist->name }}</strong>
                    <p class="muted">
                        {{ $profile->specialist->business->name }} · c {{ $profile->starts_on?->format('d.m.Y') }}
                        @if ($profile->ends_on)
                            по {{ $profile->ends_on->format('d.m.Y') }}
                        @else
                            по настоящее время
                        @endif
                    </p>
                </div>
                <a href="{{ route('schedules.create', $profile->specialist) }}" class="header-link">График сотрудника</a>
            </article>
        @empty
            <p class="muted">Пока нет графиков.</p>
        @endforelse

        {{ $profiles->links() }}
    </section>
@endsection
