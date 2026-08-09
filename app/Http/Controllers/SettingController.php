<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = [
            "session_timeout_minutes" => Setting::get("session_timeout_minutes", "30"),
            "notify_appointment_confirmed" => Setting::get("notify_appointment_confirmed", "1"),
            "notify_certificate_ready" => Setting::get("notify_certificate_ready", "1"),
            "clinic_name" => Setting::get("clinic_name", "FEMEMS"),
            "support_email" => Setting::get("support_email", "support@fememis.test"),
            "support_phone" => Setting::get("support_phone", ""),
            "require_mfa_admins" => Setting::get("require_mfa_admins", "0"),
            "password_min_length" => Setting::get("password_min_length", "8"),
        ];

        return view("settings.edit", compact("settings"));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            "session_timeout_minutes" => "required|integer|min:5|max:180",
            "notify_appointment_confirmed" => "nullable",
            "notify_certificate_ready" => "nullable",
            "clinic_name" => "required|string|max:255",
            "support_email" => "required|email",
            "support_phone" => "nullable|string|max:30",
            "require_mfa_admins" => "nullable",
            "password_min_length" => "required|integer|min:6|max:32",
        ]);

        $checkboxes = ["notify_appointment_confirmed", "notify_certificate_ready", "require_mfa_admins"];
        foreach ($checkboxes as $key) {
            $validated[$key] = $request->has($key) ? "1" : "0";
        }

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        AuditLog::record("settings.update", null, [], $validated);

        return redirect()->route("settings.edit")->with("status", "Settings updated successfully.");
    }
}
