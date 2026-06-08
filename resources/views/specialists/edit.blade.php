@extends('layouts.app')

@section('title', 'Редактирование сотрудника')

@section('content')
    <section class="card auth-card">
        <h2>Редактировать сотрудника</h2>
        <form method="POST" action="{{ route('specialists.update', $specialist) }}" class="form-stack">
            @method('PUT')
            @include('specialists._form', ['submitLabel' => 'Сохранить изменения'])
        </form>
    </section>
@endsection
