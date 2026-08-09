<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\TestResultController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClinicController;
use App\Http\Controllers\ClinicApplicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicalCaseNoteController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/certificates/verify/{code}', [CertificateVerificationController::class, 'show'])
    ->name('certificates.verify');

Route::get('/clinics/apply', [ClinicApplicationController::class, 'create'])->name('clinics.apply');
Route::post('/clinics/apply', [ClinicApplicationController::class, 'store'])->name('clinics.apply.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::patch('/documents/{document}/verify', [DocumentController::class, 'verify'])->name('documents.verify');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])
        ->name('certificates.download');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/certificates/export', [ReportController::class, 'exportCertificates'])->name('reports.certificates.export');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');

    Route::middleware('permission:patient.edit')->group(function () {
        Route::resource('patients', PatientController::class)->only(['create', 'store']);
        Route::resource('appointments', AppointmentController::class)->only(['create', 'store']);
    });
    Route::middleware('permission:patient.view,patient.edit')->group(function () {
        Route::resource('patients', PatientController::class)->only(['index', 'show']);
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::patch('/appointments/{appointment}/check-in', [AppointmentController::class, 'checkIn'])->name('appointments.check-in');
        Route::post('/medical-cases/{medicalCase}/notes', [MedicalCaseNoteController::class, 'store'])->name('medical-case-notes.store');
    });
    Route::middleware('permission:medical.enter')->group(function () {
        Route::get('/test-results', [TestResultController::class, 'index'])->name('test-results.index');
        Route::get('/test-results/{appointment}/create', [TestResultController::class, 'create'])->name('test-results.create');
        Route::post('/test-results/{appointment}', [TestResultController::class, 'store'])->name('test-results.store');
    });
    Route::middleware('permission:medical.review')->group(function () {
        Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::post('/certificates/{testResult}', [CertificateController::class, 'store'])->name('certificates.store');
        Route::post('/certificates/{certificate}/revoke', [CertificateController::class, 'revoke'])->name('certificates.revoke');
    });
    Route::middleware('permission:user.manage')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::patch('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions');
    });
    Route::middleware('permission:user.manage')->group(function () {
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::patch('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    Route::middleware('permission:audit.view')->group(function () {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    Route::middleware('permission:clinic.approve')->group(function () {
        Route::get('/clinics', [ClinicController::class, 'index'])->name('clinics.index');
        Route::get('/clinics/{clinic}', [ClinicController::class, 'show'])->name('clinics.show');
        Route::patch('/clinics/{clinic}/status', [ClinicController::class, 'updateStatus'])->name('clinics.status');
    });
});
require __DIR__.'/auth.php';
