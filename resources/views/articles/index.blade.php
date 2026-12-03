
@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <section class="articles-page">
        <h1>Новости</h1>

        <div class="articles-list">
            @foreach ($articles as $article)
                <article class="article-card">
                    <h2>{{ $article->title }}</h2>
                    <p>{{ $article->content }}</p>

                    <div class="article-actions">
                        <a href="{{ route('articles.show', [
                            'article' => $article,
                            'page' => $articles->currentPage()
                        ]) }}">
                            Читать
                        </a>


                        @can('update', $article)
                            <a href="{{ route('articles.edit', [
                                'article' => $article,
                                'page' => $articles->currentPage()
                            ]) }}">
                                Редактировать
                            </a>
                        @endcan

                        @can('delete', $article)
                            <form action="{{ route('articles.destroy', $article) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    Удалить
                                </button>
                            </form>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        <div class="articles-pagination">
            @if ($articles->onFirstPage())
                <span class="pagination-disabled">← Назад</span>
            @else
                <a href="{{ $articles->previousPageUrl() }}">← Назад</a>
            @endif

            <span class="pagination-current">
                Страница {{ $articles->currentPage() }}
                из {{ $articles->lastPage() }}
            </span>

            @if ($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}">Вперёд →</a>
            @else
                <span class="pagination-disabled">Вперёд →</span>
            @endif
        </div>
    </section>
@endsection
