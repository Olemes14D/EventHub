<?php

namespace App\Notifications;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SendConfirmationCode extends Notification
{
    protected $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Code de confirmation')
                    ->greeting('Bienvenue !')
                    ->line('Voici votre code de confirmation :')
                    ->line("🔒 **{$this->code}**")
                    ->line('Merci de vous être inscrit sur notre plateforme.');
    }
}
