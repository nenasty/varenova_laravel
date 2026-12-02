@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <section class="articles-page">
        <h1>{{ $article->title }}</h1>

        <article class="article-card">
            <p>{{ $article->content }}</p>
        </article>

        <p>
            <a href="{{ route('articles.index', [
                'page' => request('page', 1)
            ]) }}">
                ← Вернуться к статьям
            </a>
        </p>
    </section>
@endsection
