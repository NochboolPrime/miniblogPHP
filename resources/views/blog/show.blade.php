@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article>
    <header class="line">
        <h1 class="grow">{{ $post->title }}</h1>
        <small class="muted">{{ $post->created_at->format('d.m.Y H:i') }}</small>
    </header>

    @if ($post->image)
        <img src="{{ asset('storage/' . $post->image) }}" alt="Изображение поста" style="width:100%;border-radius:6px;">
    @endif

    <p style="white-space:pre-wrap;">{{ $post->content }}</p>

    @can('update', $post)
        <div class="line">
            <a href="{{ route('blog.edit', $post) }}">Редактировать</a>
            <form method="post" action="{{ route('blog.destroy', $post) }}" onsubmit="return confirm('Удалить пост?');">
                @csrf
                @method('DELETE')
                <button class="contrast" type="submit">Удалить</button>
            </form>
        </div>
    @endcan
</article>
@endsection
