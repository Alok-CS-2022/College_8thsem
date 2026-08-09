<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Appointment;
use App\Models\Certificate;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = $request->user()->clinic_id;

        [$stats, $monthly] = $this->buildReportData($clinicId);

        return view('reports.index', compact('stats', 'monthly'));
    }

    protected function buildReportData(?int $clinicId): array
    {
        $stats = [
            'total_patients' => Patient::when($clinicId, fn ($q) => $q->where('clinic_id', $clinicId))->count(),
            'total_appointments' => Appointment::when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)))->count(),
            'total_certificates' => Certificate::when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)))->count(),
            'fit_certificates' => Certificate::where('status', 'fit')->when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)))->count(),
            'unfit_certificates' => Certificate::where('status', 'unfit')->when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)))->count(),
        ];

        $monthly = Appointment::selectRaw('DATE_FORMAT(appointment_date, "%Y-%m") as month, COUNT(*) as total')
            ->when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return [$stats, $monthly];
    }

    public function exportCertificates(Request $request)
    {
        $clinicId = $request->user()->clinic_id;

        $certificates = Certificate::with('patient')
            ->when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)))
            ->latest()
            ->get();

        AuditLog::record('report.export', null, [], ['type' => 'certificates_csv', 'count' => $certificates->count()]);

        $filename = 'certificates_report_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($certificates) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Certificate Number', 'Patient Name', 'Passport', 'Status', 'Issue Date', 'Expiry Date', 'Lifecycle Status']);
            foreach ($certificates as $cert) {
                fputcsv($handle, [
                    $cert->certificate_number,
                    $cert->patient->full_name ?? '',
                    $cert->patient->passport_number ?? '',
                    $cert->status,
                    optional($cert->issue_date)->format('Y-m-d'),
                    optional($cert->expiry_date)->format('Y-m-d'),
                    $cert->lifecycle_status,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $clinicId = $request->user()->clinic_id;

        [$stats, $monthly] = $this->buildReportData($clinicId);

        AuditLog::record('report.export', null, [], ['type' => 'summary_pdf']);

        $pdf = Pdf::loadView('reports.pdf', compact('stats', 'monthly'));

        return $pdf->download('fememis_report_' . now()->format('Y-m-d') . '.pdf');
    }
}
