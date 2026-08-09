<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Certificate;
use App\Models\Patient;
use App\Models\TestResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role && $user->role->name === "Patient") {
            return $this->patientDashboard($user);
        }

        $clinicId = $user->clinic_id;
        $clinic = $user->clinic;

        $patientQuery = Patient::when($clinicId, fn ($q) => $q->where('clinic_id', $clinicId));
        $appointmentQuery = Appointment::when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)));
        $testResultQuery = TestResult::when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)));
        $certificateQuery = Certificate::when($clinicId, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('clinic_id', $clinicId)));

        $stats = [
            'patients' => (clone $patientQuery)->count(),
            'appointments' => (clone $appointmentQuery)->count(),
            'testResults' => (clone $testResultQuery)->count(),
            'certificates' => (clone $certificateQuery)->count(),
        ];

        $pipeline = [
            'appointments_today' => (clone $appointmentQuery)->whereDate('appointment_date', today())->count(),
            'tests_pending' => (clone $appointmentQuery)->where('status', 'booked')->count(),
            'review_pending' => (clone $testResultQuery)->where('status', 'ready_for_review')->count(),
            'certificates_issued' => (clone $certificateQuery)->count(),
        ];

        $recentAppointments = (clone $appointmentQuery)->with('patient')->latest()->take(5)->get();

        $health = null;
        if ($user->hasPermission('user.manage')) {
            $health = $this->systemHealth();
        }

        return view('dashboard', compact('stats', 'pipeline', 'recentAppointments', 'clinic', 'health'));
    }

    protected function patientDashboard($user)
    {
        $patient = $user->patient;

        if (!$patient) {
            return view('dashboard-patient', [
                'patient' => null,
                'upcomingAppointments' => collect(),
                'pastAppointments' => collect(),
                'certificates' => collect(),
                'latestCase' => null,
            ]);
        }

        $upcomingAppointments = $patient->appointments()
            ->whereIn('status', ['booked', 'checked_in'])
            ->orderBy('appointment_date')
            ->get();

        $pastAppointments = $patient->appointments()
            ->whereNotIn('status', ['booked', 'checked_in'])
            ->latest('appointment_date')
            ->take(5)
            ->get();

        $certificates = $patient->certificates()->latest()->get();

        return view('dashboard-patient', compact('patient', 'upcomingAppointments', 'pastAppointments', 'certificates'));
    }

    protected function systemHealth(): array
    {
        $dbOk = true;
        try {
            DB::select('SELECT 1');
        } catch (\Throwable $e) {
            $dbOk = false;
        }

        return [
            'db_ok' => $dbOk,
            'queued_jobs' => DB::table('jobs')->count(),
            'failed_jobs' => DB::table('failed_jobs')->count(),
            'checked_at' => now()->format('g:i A'),
        ];
    }
}
