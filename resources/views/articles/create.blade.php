@extends('layouts.app')

@section('title', 'Создание новости')

@section('content')
    <section class="articles-page">
        <h1>Создание новости</h1>

        <form action="{{ route('articles.store') }}" method="POST" class="registration-form" novalidate>
            @csrf

            <div class="form-group">
                <label for="title">Заголовок</label>
                <input type="text" id="title" name="title"
                       value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="content">Содержание</label>
                <textarea id="content" name="content" rows="8" required>{{ old('content') }}</textarea>
            </div>

            <button type="submit" class="registration-button">
                Создать новость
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
