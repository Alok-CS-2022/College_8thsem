<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Clinic;
use Illuminate\Http\Request;

class ClinicController extends Controller
{
    public function index()
    {
        $clinics = Clinic::latest()->get();

        return view('clinics.index', compact('clinics'));
    }

    public function show(Clinic $clinic)
    {
        $clinic->load('documents.uploadedBy', 'users');

        return view('clinics.show', compact('clinic'));
    }

    public function updateStatus(Request $request, Clinic $clinic)
    {
        $request->validate([
            'status' => 'required|in:submitted,under_review,approved,active,suspended,revoked',
        ]);

        $oldStatus = $clinic->status;

        $clinic->update(['status' => $request->status]);

        AuditLog::record('clinic.status_change', $clinic,
            ['status' => $oldStatus],
            ['status' => $request->status]
        );

        return back()->with('success', "Updated {$clinic->name}'s status to {$request->status}.");
    }
}
