<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Мини‑блог')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://unpkg.com/@picocss/pico@2/css/pico.min.css" rel="stylesheet">
    <style>
        .container { max-width: 980px; margin: 2rem auto; }
        .post-card img { width: 100%; height: auto; border-radius: 6px; }
        .line { display:flex; gap:.75rem; align-items:center; flex-wrap:wrap; }
        .grow { flex: 1 1 auto; }
        .muted { color:#666; font-size:.9rem; }
    </style>
</head>
<body>
    <nav class="container">
        <ul>
            <li><a href="{{ route('blog.index') }}">Мини‑блог</a></li>
        </ul>
        <ul>
            @auth
                <li class="muted">Привет, {{ auth()->user()->name }}</li>
                <li><a href="{{ route('blog.create') }}">Новый пост</a></li>
                <li>
                    <form method="post" action="{{ route('auth.logout') }}">
                        @csrf
                        <button type="submit" class="contrast">Выйти</button>
                    </form>
                </li>
            @endauth
            @guest
                <li><a href="{{ route('auth.login') }}">Войти</a></li>
                <li><a href="{{ route('auth.register') }}">Регистрация</a></li>
            @endguest
        </ul>
    </nav>

    <main class="container">
        @if (session('success'))
            <article class="secondary">{{ session('success') }}</article>
        @endif

        @if ($errors->any())
            <article class="contrast">
                <strong>Ошибки:</strong>
                <ul>
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </article>
        @endif

        @yield('content')
    </main>
</body>
</html>
