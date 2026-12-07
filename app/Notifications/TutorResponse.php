<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TutorResponse extends Notification
{
    use Queueable;

    public $titulo;
    public $message;

    public function __construct($titulo, $message)
    {
        $this->titulo = $titulo;
        $this->message = $message;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'titulo' => $this->titulo,
            'message' => $this->message,
            'url' => route('projects.index'),
        ];
    }
}