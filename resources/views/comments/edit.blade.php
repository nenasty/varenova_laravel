
@extends('layouts.app')

@section('title', 'Редактирование комментария')

@section('content')
    <section class="articles-page">
        <h1>Редактирование комментария</h1>

        <form action="{{ route('comments.update', $comment) }}"
              method="POST"
              class="registration-form"
              novalidate>
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="content">Комментарий</label>
                <textarea id="content" name="content"
                          rows="6" required>{{ old('content', $comment->content) }}</textarea>
            </div>

            <button type="submit" class="registration-button">
                Сохранить изменения
            </button>
        </form>

        @if ($errors->any())
            <div class="registration-errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <p class="comments-back">
            <a href="{{ route('articles.show', $comment->article_id) }}">
                ← Вернуться к новости
            </a>
        </p>
    </section>
@endsection
