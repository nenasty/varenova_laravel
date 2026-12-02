
@extends('layouts.app')

@section('title', 'Авторизация')

@section('content')
    <section class="registration-page">
        <h1>Авторизация пользователя</h1>

        <form action="{{ route('login') }}"
              method="POST"
              class="registration-form"
              novalidate>
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password"
                       name="password" required>
            </div>

            <button type="submit" class="registration-button">
                Войти
            </button>
        </form>

        @if ($errors->any())
            <div class="registration-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="comments-back">
            Нет аккаунта?
            <a href="{{ route('signin') }}">Зарегистрироваться</a>
        </p>
    </section>
@endsection
