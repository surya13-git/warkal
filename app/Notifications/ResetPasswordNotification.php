<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    public function __construct(public string $token) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the password reset email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('admin.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $data = [
            'name' => $notifiable->name,
            'url' => $url,
            'expiresIn' => (int) config('auth.passwords.users.expire', 60),
        ];

        return (new MailMessage)
            ->subject('Atur ulang password Warkop Kali Majenang')
            ->view('emails.reset-password', $data)
            ->text('emails.reset-password-text', $data);
    }
}
