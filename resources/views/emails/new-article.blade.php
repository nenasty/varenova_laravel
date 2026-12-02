<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>
<body style="font-family: Arial, sans-serif; color: #234b69;">

    <h1 style="color: #2479a5;">
        Создана новая статья
    </h1>

    <p>На сайте была опубликована новая статья.</p>

    <h2>{{ $article->title }}</h2>

    <p>{{ $article->content }}</p>

    <p>
        <strong>Дата создания:</strong>
        {{ $article->created_at->format('d.m.Y H:i') }}
    </p>

    <hr>

    <p>Это автоматическое уведомление для модератора сайта.</p>

</body>
</html>
