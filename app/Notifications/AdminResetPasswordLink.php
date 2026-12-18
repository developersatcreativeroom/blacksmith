<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminResetPasswordLink extends Notification
{
    use Queueable;

    public function __construct(
        public string $resetUrl,
        public string $accountEmail
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reset Your Password')
            ->greeting('Hello,')
            ->line('A password reset was requested for the account: ' . $this->accountEmail)
            ->action('Reset Password', $this->resetUrl)
            ->line('This link will expire in ' . config('auth.passwords.users.expire') . ' minutes.')
            ->line('If you did not request this, no further action is required.');
    }
}
