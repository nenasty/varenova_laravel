<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function show(Request $request, string $notification)
    {
        // Ищем уведомление только у текущего пользователя
        $item = $request->user()
            ->notifications()
            ->findOrFail($notification);

        // Отмечаем уведомление как прочитанное
        $item->markAsRead();

        // Получаем ID статьи из данных уведомления
        $articleId = $item->data['article_id'];

        // Переходим на страницу статьи
        return redirect()->route('articles.show', $articleId);
    }
}
