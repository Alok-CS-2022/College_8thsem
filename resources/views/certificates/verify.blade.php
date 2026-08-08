<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate Verification - FEMEMS</title>
    @vite("resources/css/app.css")
</head>
<body class="bg-paper font-sans text-ink min-h-screen flex items-center justify-center py-10 px-4">
    <div class="w-full max-w-md bg-white border border-line rounded-xl p-8 text-center">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">FEMEMS</p>
        <h1 class="font-serif text-xl font-semibold text-ink">Certificate Verification</h1>
        <p class="text-sm text-ink/50 mt-1 mb-6">Foreign Employment Medical Examination Management System</p>

        @if($result === "not_found")
            <span class="inline-block px-5 py-2 rounded-full font-semibold text-sm bg-status-expired-bg text-status-expired mb-4">
                CERTIFICATE NOT FOUND
            </span>
            <p class="text-sm text-ink/60">No certificate matches this verification code.</p>
        @else
            @if($result === "valid")
                <span class="inline-block px-5 py-2 rounded-full font-semibold text-sm bg-status-fit-bg text-status-fit mb-4">VALID</span>
            @elseif($result === "expired")
                <span class="inline-block px-5 py-2 rounded-full font-semibold text-sm bg-status-pending-bg text-status-pending mb-4">EXPIRED</span>
            @elseif($result === "revoked")
                <span class="inline-block px-5 py-2 rounded-full font-semibold text-sm bg-status-unfit-bg text-status-unfit mb-4">REVOKED</span>
            @else
                <span class="inline-block px-5 py-2 rounded-full font-semibold text-sm bg-status-unfit-bg text-status-unfit mb-4">INVALID</span>
            @endif

            <table class="w-full mt-2 text-left border-collapse">
                <tr class="border-b border-line">
                    <td class="py-2 pr-2 text-sm text-ink/50 w-2/5">Certificate Number</td>
                    <td class="py-2 text-sm font-mono text-ink">{{ $certificate->certificate_number }}</td>
                </tr>
                <tr class="border-b border-line">
                    <td class="py-2 pr-2 text-sm text-ink/50">Issued By</td>
                    <td class="py-2 text-sm text-ink">{{ $certificate->patient->clinic->name ?? "FEMEMS Clinic" }}</td>
                </tr>
                <tr class="border-b border-line">
                    <td class="py-2 pr-2 text-sm text-ink/50">Issue Date</td>
                    <td class="py-2 text-sm font-mono text-ink">{{ optional($certificate->issue_date)->format("d M Y") }}</td>
                </tr>
                <tr class="border-b border-line">
                    <td class="py-2 pr-2 text-sm text-ink/50">Expiry Date</td>
                    <td class="py-2 text-sm font-mono text-ink">{{ optional($certificate->expiry_date)->format("d M Y") }}</td>
                </tr>
                @if($result === "revoked")
                    <tr class="border-b border-line">
                        <td class="py-2 pr-2 text-sm text-ink/50">Revoked On</td>
                        <td class="py-2 text-sm font-mono text-ink">{{ optional($certificate->revoked_at)->format("d M Y") }}</td>
                    </tr>
                @endif
            </table>
        @endif
    </div>
</body>
</html>
