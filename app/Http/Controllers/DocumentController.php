<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\Document;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'documentable_type' => 'required|in:patient,clinic',
            'documentable_id' => 'required|integer',
            'document_type' => 'required|string|max:100',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'expiry_date' => 'nullable|date',
        ]);

        $modelClass = $validated['documentable_type'] === 'patient' ? Patient::class : Clinic::class;
        $documentable = $modelClass::findOrFail($validated['documentable_id']);

        $user = $request->user();
        if ($validated['documentable_type'] === 'patient') {
            abort_unless($user->clinic_id === $documentable->clinic_id || $user->id === $documentable->user_id, 403);
        } else {
            abort_unless($user->clinic_id === $documentable->id || $user->hasPermission('clinic.approve'), 403);
        }

        $file = $request->file('file');
        $storedPath = $file->store('documents', 'public');

        $previousVersion = Document::where('documentable_type', $modelClass)
            ->where('documentable_id', $documentable->id)
            ->where('document_type', $validated['document_type'])
            ->latest()
            ->first();

        $document = Document::create([
            'documentable_type' => $modelClass,
            'documentable_id' => $documentable->id,
            'document_type' => $validated['document_type'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $storedPath,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => $user->id,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'version' => $previousVersion ? $previousVersion->version + 1 : 1,
            'previous_version_id' => $previousVersion?->id,
        ]);

        AuditLog::record('document.upload', $document, [], [
            'document_type' => $document->document_type,
            'file_name' => $document->file_name,
        ]);

        return back()->with('success', "Document '{$document->file_name}' uploaded successfully.");
    }

    public function download(Request $request, Document $document)
    {
        $user = $request->user();
        $documentable = $document->documentable;

        $isAuthorized = false;
        if ($documentable instanceof Patient) {
            $isAuthorized = $user->clinic_id === $documentable->clinic_id || $user->id === $documentable->user_id;
        } elseif ($documentable instanceof Clinic) {
            $isAuthorized = $user->clinic_id === $documentable->id || $user->hasPermission('clinic.approve');
        }

        abort_unless($isAuthorized, 403, 'You do not have permission to access this document.');

        AuditLog::record('document.download', $document);

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    public function verify(Request $request, Document $document)
    {
        $validated = $request->validate([
            'verification_status' => 'required|in:verified,rejected',
        ]);

        $document->update([
            'verification_status' => $validated['verification_status'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        AuditLog::record('document.verify', $document, [], [
            'verification_status' => $validated['verification_status'],
        ]);

        return back()->with('success', "Document marked as {$validated['verification_status']}.");
    }

    public function destroy(Request $request, Document $document)
    {
        $user = $request->user();
        abort_unless($user->hasPermission('clinic.approve') || $user->hasPermission('user.manage'), 403);

        AuditLog::record('document.delete', $document, [
            'file_name' => $document->file_name,
        ]);

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }
}
