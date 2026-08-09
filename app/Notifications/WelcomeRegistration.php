<?php
namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class WelcomeRegistration extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public User $user)
    {
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Welcome to FEMEMS',
            'message' => "Your account has been created successfully. You can now book appointments and manage your medical certification.",
        ];
    }

    public function toMail($notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Welcome to FEMEMS')
            ->greeting('Welcome, ' . $this->user->name . '!')
            ->line('Your FEMEMS account has been created successfully.')
            ->line('You can now log in to book appointments, track your medical examination status, and download verified certificates once issued.')
            ->action('Go to Dashboard', route('dashboard'))
            ->line('Thank you for using FEMEMS.');
    }
}
