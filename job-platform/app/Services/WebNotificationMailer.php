<?php

namespace App\Services;

use App\Mail\WebNotificationMail;
use App\Models\Notification;
use Illuminate\Support\Facades\Mail;
use LogicException;

class WebNotificationMailer
{
    public function send(Notification $notification): void
    {
        $recipient = $notification->user;

        if ($recipient === null) {
            throw new LogicException("Notification {$notification->id} has no recipient.");
        }

        Mail::to($recipient->email)->send(new WebNotificationMail($notification));
    }
}
