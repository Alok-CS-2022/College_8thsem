<?php
namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CertificateVerificationController extends Controller
{
    public function show(Request $request, string $code)
    {
        $certificate = Certificate::with('patient')->where('verification_code', $code)->first();

        if (!$certificate) {
            Log::info('Certificate verification: not found', ['code' => $code, 'ip' => $request->ip()]);
            return view('certificates.verify', [
                'result' => 'not_found',
                'certificate' => null,
            ]);
        }

        Log::info('Certificate verification attempt', [
            'certificate_id' => $certificate->id,
            'ip' => $request->ip(),
        ]);

        if ($certificate->lifecycle_status === 'revoked') {
            $result = 'revoked';
        } elseif ($certificate->isExpired()) {
            $result = 'expired';
        } elseif ($certificate->isValid()) {
            $result = 'valid';
        } else {
            $result = 'invalid';
        }

        return view('certificates.verify', [
            'result' => $result,
            'certificate' => $certificate,
        ]);
    }
}
