<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @vite(['resources/js/app.js'])
</head>
<body>

<header>
    <nav>
        <div class="nav-links">
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('articles.index') }}">Новости</a>
            <a href="{{ route('about') }}">О нас</a>
            <a href="{{ route('contacts') }}">Контакты</a>

            @can('create', App\Models\Article::class)
                <a href="{{ route('articles.create') }}" class="nav-create">
                    + Создать новость
                </a>
            @endcan

            @can('moderate-comments')
                <a href="{{ route('comments.moderation') }}">
                    Модерация комментариев
                </a>
            @endcan
        </div>

        <div class="nav-auth">
            @guest
                <a href="{{ route('signin') }}">Регистрация</a>
                <a href="{{ route('login') }}">Войти</a>
            @endguest

            @auth
                @if (Auth::user()->role?->name === 'reader')
                    @php
                        $unreadNotifications = Auth::user()
                            ->unreadNotifications()
                            ->latest()
                            ->get();
                    @endphp

                    <details class="notifications-dropdown">
                        <summary class="notifications-toggle">
                            Уведомления
                            <span class="notifications-count">
                                {{ $unreadNotifications->count() }}
                            </span>
                        </summary>

                        <div class="notifications-menu">
                            <h3>Новые статьи</h3>

                            @forelse ($unreadNotifications as $notification)
                                <a
                                    href="{{ route('notifications.show', $notification->id) }}"
                                    class="notifications-link"
                                >
                                    {{ $notification->data['title'] ?? 'Новая статья' }}
                                </a>
                            @empty
                                <p class="notifications-empty">
                                    Непрочитанных уведомлений нет.
                                </p>
                            @endforelse
                        </div>
                    </details>
                @endif

                <span class="nav-user">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}"
                      method="POST"
                      class="logout-form">
                    @csrf

                    <button type="submit" class="logout-button">
                        Выйти
                    </button>
                </form>
            @endauth
        </div>
    </nav>
</header>

<!-- ЛР11 — всплывающие уведомления через Vue -->
<div id="app"></div>

<main>
    @yield('content')
</main>

<footer>
    <p>Варенова Анастасия, группа 251-321</p>
</footer>

</body>
</html>
