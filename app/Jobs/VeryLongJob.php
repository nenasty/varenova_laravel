<?php

namespace App\Jobs;

use App\Models\Article;
use App\Models\User;
use App\Mail\NewArticleMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class VeryLongJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Article $article
    ) {
    }

    public function handle(): void
    {
        $moderator = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->first();

        if ($moderator) {
            Mail::to($moderator->email)
                ->send(new NewArticleMail($this->article));
        }
    }
}