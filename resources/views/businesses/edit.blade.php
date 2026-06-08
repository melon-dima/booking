@extends('layouts.app')

@section('title', 'Редактирование организации')

@section('content')
    <section class="card auth-card">
        <h2>Редактировать организацию</h2>
        <form method="POST" action="{{ route('businesses.update', $business) }}" class="form-stack">
            @method('PUT')
            @include('businesses._form', ['submitLabel' => 'Сохранить изменения'])
        </form>
    </section>
@endsection
