@extends('layouts.app')

@section('title', 'Новый пост')

@section('content')
<h2>Новый пост</h2>

<form method="post" action="{{ route('blog.store') }}" enctype="multipart/form-data">
    @csrf
    <label>
        Заголовок
        <input type="text" name="title" value="{{ old('title') }}" required maxlength="150">
    </label>

    <label>
        Содержимое
        <textarea name="content" rows="10" required>{{ old('content') }}</textarea>
    </label>

    <label>
        Изображение (опционально)
        <input type="file" name="image" accept="image/*">
    </label>

    <button type="submit">Создать</button>
</form>
@endsection
