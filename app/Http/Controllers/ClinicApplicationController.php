<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Clinic;
use Illuminate\Http\Request;

class ClinicApplicationController extends Controller
{
    public function create()
    {
        return view('clinics.apply');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:100|unique:clinics,registration_number',
            'address' => 'required|string',
            'contact_number' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'license_number' => 'required|string|max:100',
            'license_expiry_date' => 'required|date|after:today',
            'contact_person_name' => 'required|string|max:255',
            'contact_person_position' => 'required|string|max:255',
        ]);

        $validated['status'] = 'submitted';

        $clinic = Clinic::create($validated);

        AuditLog::record('clinic.application_submitted', $clinic, [], [
            'name' => $clinic->name,
            'registration_number' => $clinic->registration_number,
        ]);

        return redirect()->route('clinics.apply')
            ->with('success', "Application submitted for {$clinic->name}. You'll be notified once it's reviewed. Reference: Clinic #{$clinic->id}");
    }
}
