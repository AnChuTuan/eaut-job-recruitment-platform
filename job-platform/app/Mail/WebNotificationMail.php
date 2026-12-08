<?php

namespace App\Mail;

use App\Models\Notification as UserNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WebNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly UserNotification $notification) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->notification->title);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.web-notification',
            with: ['loginUrl' => route('login')],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
