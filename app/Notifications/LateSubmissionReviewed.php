<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LateSubmissionReviewed extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'titulo' => $this->title,
            'message' => $this->message,
            'url' => route('projects.index'),
        ];
    }
}
