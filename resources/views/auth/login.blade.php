@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<h2>Вход</h2>

<form method="post" action="{{ route('auth.login.submit') }}">
    @csrf

    <label>
        Email
        <input type="email" name="email" value="{{ old('email') }}" required>
    </label>

    <label>
        Пароль
        <input type="password" name="password" required>
    </label>

    <label>
        <input type="checkbox" name="remember"> Запомнить меня
    </label>

    <button type="submit">Войти</button>

    <p class="muted">Нет аккаунта? <a href="{{ route('auth.register') }}">Регистрация</a></p>
</form>
@endsection
