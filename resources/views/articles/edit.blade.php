@extends('layouts.app')

@section('title', 'Редактирование новости')

@section('content')
    <section class="articles-page">
        <h1>Редактирование новости</h1>
        {{--указывает, какую новость нужно обновить--}}
        <form action="{{ route('articles.update', $article) }}" method="POST" class="registration-form" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" name="page" value="{{ request('page', 1) }}">

            <div class="form-group">
                <label for="title">Заголовок</label>
                <input type="text" id="title" name="title"
                       value="{{ old('title', $article->title) }}" required>
            </div>

            <div class="form-group">
                <label for="content">Содержание</label>
                <textarea id="content" name="content" rows="8" required>{{ old('content', $article->content) }}</textarea>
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
    </section>
@endsection
