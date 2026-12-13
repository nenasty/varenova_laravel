<?php

namespace App\Console\Commands;

use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyStatistics extends Command
{
    protected $signature = 'statistics:daily';

    protected $description = 'Отправка статистики сайта модераторам';

    public function handle(): int
    {
        // ЛР14 — статистика за текущий день
        $today = today();

        $viewsCount = ArticleView::whereDate(
            'created_at',
            $today
        )->count();

        $commentsCount = Comment::whereDate(
            'created_at',
            $today
        )->count();

        // Получаем пользователей с ролью модератора
        $moderators = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->get();

        if ($moderators->isEmpty()) {
            $this->warn('Модераторы не найдены.');

            return self::FAILURE;
        }

        $message = "Статистика сайта за "
            . $today->format('d.m.Y')
            . "\n\nПросмотры статей: {$viewsCount}"
            . "\nНовые комментарии: {$commentsCount}";

        foreach ($moderators as $moderator) {
            Mail::raw($message, function ($mail) use ($moderator) {
                $mail->to($moderator->email)
                    ->subject('Ежедневная статистика сайта');
            });
        }

        $this->info('Статистика отправлена модераторам.');

        return self::SUCCESS;
    }
}
