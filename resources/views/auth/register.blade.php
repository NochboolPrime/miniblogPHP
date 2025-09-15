@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<h2>Регистрация</h2>

<form method="post" action="{{ route('auth.register.submit') }}">
    @csrf
    <label>
        Имя
        <input type="text" name="name" value="{{ old('name') }}" required>
    </label>

    <label>
        Email
        <input type="email" name="email" value="{{ old('email') }}" required>
    </label>

    <label>
        Пароль
        <input type="password" name="password" required>
    </label>

    <label>
        Подтверждение пароля
        <input type="password" name="password_confirmation" required>
    </label>

    <button type="submit">Зарегистрироваться</button>

    <p class="muted">Есть аккаунт? <a href="{{ route('auth.login') }}">Войти</a></p>
</form>
@endsection
