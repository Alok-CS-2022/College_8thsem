<?php
namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class CertificateReady extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Certificate $certificate)
    {
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Certificate Ready',
            'message' => "Your medical certificate {$this->certificate->certificate_number} is ready to download.",
            'certificate_id' => $this->certificate->id,
            'certificate_number' => $this->certificate->certificate_number,
        ];
    }
}
