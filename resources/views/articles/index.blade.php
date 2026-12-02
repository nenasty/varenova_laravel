@extends('layouts.app')

@section('title', 'Статьи')

@section('content')
    <section class="articles-page">
        <h1>Статьи</h1>

        <div class="articles-list">
            @foreach ($articles as $article)
                <article class="article-card">
                    <h2>{{ $article->title }}</h2>
                    <p>{{ Str::limit($article->content, 220) }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection