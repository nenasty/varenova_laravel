@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
<section class="articles-page">
    <h1>Модерация комментариев</h1>

    @if ($comments->isEmpty())
        <p>Нет комментариев, ожидающих модерации.</p>
    @else
        <div class="articles-list">
            @foreach ($comments as $comment)
                <article class="article-card">
                    <h2>{{ $comment->article->title }}</h2>

                    <p><strong>Автор:</strong>
                        {{ $comment->user?->name ?? 'Неизвестный пользователь' }}
                    </p>

                    <p>{{ $comment->content }}</p>

                    <div class="article-actions">
                        <form action="{{ route('comments.approve', $comment) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="registration-button">
                                Принять
                            </button>
                        </form>

                        <form action="{{ route('comments.reject', $comment) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-button">
                                Отклонить
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection