@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <section class="registration-page">
        <h1>Регистрация пользователя</h1>

        <form action="{{ route('signin') }}" method="POST" class="registration-form">
            @csrf

            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password"
                       name="password" minlength="8" required>
            </div>

            <button type="submit" class="registration-button">
                Зарегистрироваться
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
    </section>
@endsection
