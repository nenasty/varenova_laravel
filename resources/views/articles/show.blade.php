@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <section class="articles-page">
        <h1>{{ $article->title }}</h1>

        <article class="article-card">
            <p>{{ $article->content }}</p>
        </article>

        <h2 class="comments-title">
            Комментарии ({{ $article->comments->count() }})
        </h2>

        <div class="articles-list">
            @forelse ($article->comments as $comment)
                <div class="article-card">
                    <p><strong>Автор:</strong> {{ $comment->user?->name ?? 'Неизвестный пользователь' }}</p>
                    <p>{{ $comment->content }}</p>



                    @can('manage-comments', $comment)
                        <div class="article-actions">
                            <a href="{{ route('comments.edit', $comment) }}">
                                Редактировать
                            </a>

                            <form action="{{ route('comments.destroy', $comment) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    Удалить
                                </button>
                            </form>
                        </div>
                    @endcan

                </div>
            @empty
                <p>Пока нет комментариев.</p>
            @endforelse
        </div>

        @auth
            <h2 class="comments-title">Оставить комментарий</h2>

            <form action="{{ route('comments.store') }}"
                  method="POST"
                  class="registration-form"
                  novalidate>
                @csrf

                <input type="hidden" name="article_id"
                       value="{{ $article->id }}">

                <div class="form-group">
                    <label for="content">Комментарий</label>
                    <textarea id="content" name="content"
                              rows="5" required>{{ old('content') }}</textarea>
                </div>

                <button type="submit" class="registration-button">
                    Отправить комментарий
                </button>
            </form>

            @if (session('success'))
                <div class="registration-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="registration-errors">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        @else
            <p class="comments-back">
                <a href="{{ route('login') }}">Войдите</a>,
                чтобы оставить комментарий.
            </p>
        @endauth

        <p class="comments-back">
            <a href="{{ route('articles.index', [
                'page' => request('page', 1)
            ]) }}">
                ← Вернуться к новостям
            </a>
        </p>
    </section>
@endsection
