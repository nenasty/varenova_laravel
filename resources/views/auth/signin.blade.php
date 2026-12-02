
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
</head>
<body>
    <h1>Регистрация пользователя</h1>

    <form action="{{ url('/signin') }}" method="POST">
        @csrf

        <label for="name">Имя:</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        <br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        <br><br>

        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" required>
        <br><br>

        <button type="submit">Зарегистрироваться</button>
    </form>


    @if ($errors->any())
        <div style="color: red;">
            <p>Пожалуйста, исправьте ошибки:</p>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</body>
</html>
