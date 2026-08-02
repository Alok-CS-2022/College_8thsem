<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Certificate extends Model
{
    protected $fillable = [
        "patient_id", "test_result_id", "doctor_id", "status", "reason",
        "issue_date", "expiry_date", "pdf_path", "qr_path",
        "certificate_number", "verification_code",
        "lifecycle_status", "revocation_reason", "revoked_at",
    ];
    protected $casts = [
        "issue_date" => "date",
        "expiry_date" => "date",
        "revoked_at" => "datetime",
    ];

    protected static function booted()
    {
        static::creating(function ($certificate) {
            if (empty($certificate->certificate_number)) {
                $year = now()->year;
                $next = static::whereYear('created_at', $year)->count() + 1;
                $certificate->certificate_number = "FEMEMS-{$year}-" . str_pad((string) $next, 6, "0", STR_PAD_LEFT);
            }
            if (empty($certificate->verification_code)) {
                $certificate->verification_code = Str::random(24);
            }
        });
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function isValid(): bool
    {
        return $this->lifecycle_status === 'active' && !$this->isExpired();
    }

    public function patient() { return $this->belongsTo(Patient::class); }
    public function testResult() { return $this->belongsTo(TestResult::class); }
    public function doctor() { return $this->belongsTo(User::class, "doctor_id"); }
}
