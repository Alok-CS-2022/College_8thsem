@props(["status"])

@php
$map = [
    "fit" => ["fit", "verified", "active", "approved"],
    "unfit" => ["unfit", "rejected", "revoked", "suspended"],
    "pending" => ["pending", "requires_review", "submitted", "under_review", "in_progress", "booked", "checked_in"],
    "expired" => ["expired", "blocked", "deleted"],
];
$variant = "expired";
foreach ($map as $key => $values) {
    if (in_array(strtolower($status), $values)) {
        $variant = $key;
        break;
    }
}
$colors = [
    "fit" => "text-status-fit bg-status-fit-bg border-status-fit/30",
    "unfit" => "text-status-unfit bg-status-unfit-bg border-status-unfit/30",
    "pending" => "text-status-pending bg-status-pending-bg border-status-pending/30",
    "expired" => "text-status-expired bg-status-expired-bg border-status-expired/30",
];
@endphp

<span {{ $attributes->merge(["class" => "inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border " . $colors[$variant]]) }}>
    {{ ucfirst(str_replace("_", " ", $status)) }}
</span>
