@extends('layouts.app')

@section('title', 'Организации')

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
            <h2>Организации</h2>
            <a href="{{ route('businesses.create') }}" class="header-link">Добавить новую</a>
        </div>

        @forelse ($businesses as $business)
            <article class="list-row">
                <div>
                    <strong>{{ $business->name }}</strong>
                    <p class="muted">{{ $business->address }} · {{ $business->phone }} · {{ $business->contact_email }}</p>
                </div>
                <div class="row-actions">
                    <a href="{{ route('businesses.edit', $business) }}" class="header-link">Редактировать</a>
                    <form method="POST" action="{{ route('businesses.destroy', $business) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger-btn">Удалить</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="muted">Пока нет организаций.</p>
        @endforelse

        {{ $businesses->links() }}
    </section>
@endsection
