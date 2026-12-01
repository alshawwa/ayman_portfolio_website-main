<?php

namespace App\Notifications;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessage extends Notification
{
    public function __construct(private Message $message) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = $this->message;

        return (new MailMessage)
            ->subject("رسالة جديدة: {$message->request_type->getLabel()} — {$message->name}")
            ->greeting('رسالة جديدة من الموقع')
            ->line("الاسم: {$message->name}")
            ->lineIf((bool) $message->email, "البريد: {$message->email}")
            ->lineIf((bool) $message->phone, "الهاتف: {$message->phone}")
            ->lineIf((bool) $message->work, "بخصوص العمل: {$message->work?->title}")
            ->line($message->body)
            ->action('فتح الرسالة', MessageResource::getUrl('view', ['record' => $message]));
    }
}
