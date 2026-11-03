<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Base class for all application notifications.
 *
 * Channels:
 *  - database: always on (in-app notification bell)
 *  - mail: enabled via config('notification.mail_enabled')
 *  - push: the payload produced by toDatabase() is already push-compatible
 *    (title/message/url/icon) so a broadcast/webpush channel can be added
 *    without touching the notification classes.
 */
abstract class BaseNotification extends Notification
{
    use Queueable;

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (config('notification.mail_enabled', false)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * @return array<string, mixed>
     */
    abstract public function toDatabase(object $notifiable): array;

    public function toMail(object $notifiable): MailMessage
    {
        $data = $this->toDatabase($notifiable);

        return (new MailMessage)
            ->subject($data['title'])
            ->greeting('Halo!')
            ->line($data['message'])
            ->action('Lihat Detail', url($data['url'] ?? '/'))
            ->line('Terima kasih telah menggunakan '.config('app.name').'.');
    }
}
