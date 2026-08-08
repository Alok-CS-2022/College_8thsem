<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Clinic Application</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">{{ $clinic->name }}</h2>
    </x-slot>
    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session("success"))
                <div class="p-3 bg-status-fit-bg text-status-fit rounded-lg text-sm">{{ session("success") }}</div>
            @endif

            <div class="bg-white border border-line rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-serif text-lg font-semibold text-ink">Application Details</h3>
                    <x-status-badge :status="$clinic->status" />
                </div>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-ink/50">Registration Number</dt><dd class="font-mono text-ink">{{ $clinic->registration_number }}</dd></div>
                    <div><dt class="text-ink/50">License Number</dt><dd class="font-mono text-ink">{{ $clinic->license_number }}</dd></div>
                    <div><dt class="text-ink/50">License Expiry</dt><dd class="font-mono text-ink">{{ optional($clinic->license_expiry_date)->format("Y-m-d") }}</dd></div>
                    <div><dt class="text-ink/50">Contact Person</dt><dd class="text-ink">{{ $clinic->contact_person_name }} ({{ $clinic->contact_person_position }})</dd></div>
                    <div><dt class="text-ink/50">Phone</dt><dd class="text-ink">{{ $clinic->contact_number }}</dd></div>
                    <div><dt class="text-ink/50">Email</dt><dd class="text-ink">{{ $clinic->email }}</dd></div>
                    <div class="col-span-2"><dt class="text-ink/50">Address</dt><dd class="text-ink">{{ $clinic->address }}</dd></div>
                </dl>
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif text-lg font-semibold text-ink mb-4">Documents</h3>
                <div class="space-y-2 mb-4">
                    @forelse ($clinic->documents as $doc)
                        <div class="flex items-center justify-between text-sm border border-line rounded-lg p-3">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-ink">{{ $doc->document_type }}</span>
                                <span class="text-ink/50">— {{ $doc->file_name }}</span>
                                <x-status-badge :status="$doc->verification_status" />
                            </div>
                            <div class="flex gap-3 items-center">
                                <a href="{{ route("documents.download", $doc) }}" class="text-primary-600 text-xs font-medium hover:underline">Download</a>
                                @if($doc->verification_status === "pending")
                                    <form method="POST" action="{{ route("documents.verify", $doc) }}" class="inline">
                                        @csrf @method("PATCH")
                                        <input type="hidden" name="verification_status" value="verified">
                                        <button class="text-status-fit text-xs font-medium hover:underline">Verify</button>
                                    </form>
                                    <form method="POST" action="{{ route("documents.verify", $doc) }}" class="inline">
                                        @csrf @method("PATCH")
                                        <input type="hidden" name="verification_status" value="rejected">
                                        <button class="text-status-unfit text-xs font-medium hover:underline">Reject</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-ink/40">No documents submitted yet.</p>
                    @endforelse
                </div>
                <form method="POST" action="{{ route("documents.store") }}" enctype="multipart/form-data" class="flex gap-3 items-end flex-wrap border-t border-line pt-4">
                    @csrf
                    <input type="hidden" name="documentable_type" value="clinic">
                    <input type="hidden" name="documentable_id" value="{{ $clinic->id }}">
                    <div>
                        <x-input-label value="Document Type" />
                        <select name="document_type" class="rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4" required>
                            <option value="registration_certificate">Registration Certificate</option>
                            <option value="medical_license">Medical License</option>
                            <option value="government_approval">Government Approval</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label value="File" />
                        <input type="file" name="file" class="text-sm" required>
                    </div>
                    <x-secondary-button type="submit">Upload</x-secondary-button>
                </form>
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif text-lg font-semibold text-ink mb-4">Change Status</h3>
                <form method="POST" action="{{ route("clinics.status", $clinic) }}" class="flex gap-3">
                    @csrf
                    @method("PATCH")
                    <select name="status" class="rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                        @foreach (["submitted", "under_review", "approved", "active", "suspended", "revoked"] as $status)
                            <option value="{{ $status }}" @selected($clinic->status === $status)>{{ str_replace("_", " ", $status) }}</option>
                        @endforeach
                    </select>
                    <x-primary-button type="submit">Save</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
