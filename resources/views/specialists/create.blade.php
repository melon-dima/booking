@extends('layouts.app')

@section('title', 'Новый сотрудник')

@section('content')
    <section class="card auth-card">
        <h2>Добавить сотрудника</h2>
        <form method="POST" action="{{ route('specialists.store') }}" class="form-stack">
            @include('specialists._form', ['submitLabel' => 'Сохранить сотрудника'])
        </form>
    </section>
@endsection
