<?php

namespace App\Mail;

use App\Models\Post;
use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewArticlePublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Post $post,
        public Subscription $subscription,
        public string $followReason,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Huit News] Bài báo mới: ' . $this->post->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-article',
        );
    }
}
