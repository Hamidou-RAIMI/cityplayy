<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GameInvitationNotification extends Notification
{
    use Queueable;

    protected $url;
    protected $cityName;

    public function __construct($url, $cityName)
    {
        $this->url = $url;
        $this->cityName = $cityName;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject("Nouvelle invitation CityPlay - {$this->cityName}")
                    ->greeting("Bonjour {$notifiable->name} !")
                    ->line("La mairie de {$this->cityName} vous invite à participer à un nouveau parcours CityPlay.")
                    ->action('Rejoindre le jeu', $this->url)
                    ->line('Amusez-vous bien et découvrez votre ville autrement !');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => "Nouvelle invitation de la mairie de {$this->cityName}",
            'url' => $this->url,
            'type' => 'invitation'
        ];
    }
}
