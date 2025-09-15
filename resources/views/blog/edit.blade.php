@extends('layouts.app')

@section('title', 'Редактировать пост')

@section('content')
<h2>Редактировать пост</h2>

<form method="post" action="{{ route('blog.update', $post) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>
        Заголовок
        <input type="text" name="title" value="{{ old('title', $post->title) }}" required maxlength="150">
    </label>

    <label>
        Содержимое
        <textarea name="content" rows="10" required>{{ old('content', $post->content) }}</textarea>
    </label>

    @if ($post->image)
        <p>Текущее изображение:</p>
        <img src="{{ asset('storage/' . $post->image) }}" alt="" style="max-width:100%;border-radius:6px;">
    @endif

    <label>
        Новое изображение (опционально, заменит текущее)
        <input type="file" name="image" accept="image/*">
    </label>

    <div class="line">
        <button type="submit">Сохранить</button>
        <a class="secondary" href="{{ route('blog.show', $post) }}">Отмена</a>
    </div>
</form>
@endsection
