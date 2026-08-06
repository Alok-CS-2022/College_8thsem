<?php
namespace App\Jobs;
use App\Models\Certificate;
use App\Notifications\CertificateReady;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class GenerateCertificatePdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public int $tries = 3;
    public function __construct(public Certificate $certificate)
    {
    }
    public function handle(): void
    {
        $this->certificate->load('patient.user', 'doctor', 'testResult');
        $verifyUrl = rtrim(config('app.url'), '/') . '/certificates/verify/' . $this->certificate->verification_code;
        $qrSvg = QrCode::format('svg')->size(200)->generate($verifyUrl);
        $qrFilename = 'certificates/qr-' . $this->certificate->id . '.svg';
        Storage::disk('public')->put($qrFilename, $qrSvg);
        $pdf = Pdf::loadView('certificates.pdf', [
            'certificate' => $this->certificate,
            'verifyUrl' => $verifyUrl,
        ]);
        $filename = 'certificates/certificate-' . $this->certificate->id . '.pdf';
        Storage::disk('public')->put($filename, $pdf->output());
        $this->certificate->update([
            'pdf_path' => $filename,
            'qr_path' => $qrFilename,
            'lifecycle_status' => 'active',
        ]);

        if ($this->certificate->patient->user) {
            $this->certificate->patient->user->notify(new CertificateReady($this->certificate));
        }
    }
}
