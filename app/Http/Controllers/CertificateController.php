<?php
namespace App\Http\Controllers;
use App\Jobs\GenerateCertificatePdf;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\TestResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = $request->user()->clinic_id;
        $pendingReview = TestResult::with("patient")
            ->where("status", "ready_for_review")
            ->when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)))
            ->get();
        $certificates = Certificate::with("patient")
            ->when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)))
            ->latest()->get();
        return view("certificates.index", compact("pendingReview", "certificates"));
    }
    public function store(Request $request, TestResult $testResult)
    {
        $validated = $request->validate([
            "status" => "required|in:fit,unfit,requires_review",
            "reason" => "nullable|string",
        ]);
        if (in_array($validated['status'], ['unfit', 'requires_review']) && empty($validated['reason'])) {
            throw ValidationException::withMessages([
                'reason' => 'A reason is required when rejecting or flagging a case for further examination.',
            ]);
        }
        $medicalCase = $testResult->appointment?->medicalCase;
        if ($medicalCase && !$medicalCase->isReadyForCertificate()) {
            throw ValidationException::withMessages([
                'status' => 'Certificate cannot be generated: required examination steps are incomplete.',
            ]);
        }
        $certificate = Certificate::create([
            "patient_id" => $testResult->patient_id,
            "test_result_id" => $testResult->id,
            "doctor_id" => auth()->id(),
            "status" => $validated["status"],
            "reason" => $validated['reason'] ?? null,
            "issue_date" => now(),
            "expiry_date" => now()->addMonths(6),
        ]);

        AuditLog::record('certificate.decision', $certificate, [], [
            'status' => $validated['status'],
            'patient_id' => $testResult->patient_id,
            'reason' => $validated['reason'] ?? null,
        ]);

        $testResult->update(["status" => "reviewed"]);
        if ($medicalCase) {
            $medicalCase->update([
                'doctor_reviewed' => true,
                'status' => $validated['status'] === 'fit' ? 'certificate_generated' : 'rejected',
                'assigned_doctor_id' => auth()->id(),
            ]);
        }
        if ($validated['status'] === 'fit') {
            GenerateCertificatePdf::dispatch($certificate);
        }
        return redirect()->route("certificates.index")
            ->with("success", "Decision recorded for " . $testResult->patient->full_name . ".");
    }

    public function download(Request $request, Certificate $certificate)
    {
        $user = $request->user();
        $isOwner = $certificate->patient->user_id === $user->id;
        $isClinicStaff = $user->clinic_id && $certificate->patient->clinic_id === $user->clinic_id;

        abort_unless($isOwner || $isClinicStaff, 403, 'You do not have permission to download this certificate.');
        abort_if(empty($certificate->pdf_path), 404, 'Certificate PDF is not ready yet.');

        AuditLog::record('certificate.download', $certificate);

        return Storage::disk('public')->download($certificate->pdf_path, $certificate->certificate_number . '.pdf');
    }

    public function revoke(Request $request, Certificate $certificate)
    {
        $validated = $request->validate([
            'revocation_reason' => 'required|string|min:5',
        ]);

        $oldStatus = $certificate->lifecycle_status;

        $certificate->update([
            'lifecycle_status' => 'revoked',
            'revocation_reason' => $validated['revocation_reason'],
            'revoked_at' => now(),
        ]);

        AuditLog::record('certificate.revoke', $certificate,
            ['lifecycle_status' => $oldStatus],
            ['lifecycle_status' => 'revoked', 'reason' => $validated['revocation_reason']]
        );

        return redirect()->route('certificates.index')
            ->with('success', "Certificate {$certificate->certificate_number} has been revoked.");
    }
}
