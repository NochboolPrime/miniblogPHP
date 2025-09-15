@extends('layouts.app')

@section('title', 'Блог')

@section('content')
<form method="get" class="line" role="search">
    <input class="grow" type="search" name="q" placeholder="Поиск по заголовку или содержимому" value="{{ $q }}">
    <button type="submit">Найти</button>
</form>

<hr>

@forelse ($posts as $post)
    <article class="post-card">
        <header class="line">
            <h3 class="grow" style="margin:0">
                <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
            </h3>
            <small class="muted">{{ $post->created_at->format('d.m.Y H:i') }}</small>
        </header>

        @if ($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" alt="Изображение поста">
        @endif

        <p>{{ Str::limit($post->content, 250) }}</p>

        <footer class="line">
            <small class="muted">Автор: {{ $post->user?->name ?? 'Неизвестно' }}</small>
            <a class="grow" href="{{ route('blog.show', $post) }}">Читать далее</a>
            @can('update', $post)
                <a href="{{ route('blog.edit', $post) }}">Редактировать</a>
            @endcan
        </footer>
    </article>
@empty
    <p>Постов пока нет.</p>
@endforelse

{{ $posts->links() }}
@endsection
