@extends('layouts.app')

@section('title', 'Новая организация')

@section('content')
    <section class="card auth-card">
        <h2>Добавить организацию</h2>
        <form method="POST" action="{{ route('businesses.store') }}" class="form-stack">
            @include('businesses._form', ['submitLabel' => 'Сохранить организацию'])
        </form>
    </section>
@endsection
