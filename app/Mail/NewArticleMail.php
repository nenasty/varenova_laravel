<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewArticleMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Article $article)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Создана новая статья',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-article',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
