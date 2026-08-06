<?php
namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class AppointmentConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Appointment $appointment)
    {
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Appointment Confirmed',
            'message' => "Your medical appointment is booked for {$this->appointment->appointment_date} at {$this->appointment->appointment_time}.",
            'appointment_id' => $this->appointment->id,
        ];
    }
}
