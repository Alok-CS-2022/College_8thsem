<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Patient Record</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">{{ $patient->full_name }}</h2>
    </x-slot>
    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session("success"))
                <div class="p-3 bg-status-fit-bg text-status-fit rounded-lg text-sm">{{ session("success") }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 bg-status-unfit-bg text-status-unfit rounded-lg text-sm">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="bg-white border border-line rounded-xl p-6">
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-xs text-ink/40 uppercase tracking-wide mb-0.5">Passport</dt><dd class="font-mono">{{ $patient->passport_number }}</dd></div>
                    <div><dt class="text-xs text-ink/40 uppercase tracking-wide mb-0.5">Date of Birth</dt><dd>{{ $patient->date_of_birth }}</dd></div>
                    <div><dt class="text-xs text-ink/40 uppercase tracking-wide mb-0.5">Gender</dt><dd>{{ $patient->gender }}</dd></div>
                    <div><dt class="text-xs text-ink/40 uppercase tracking-wide mb-0.5">Phone</dt><dd>{{ $patient->phone }}</dd></div>
                    <div><dt class="text-xs text-ink/40 uppercase tracking-wide mb-0.5">Destination</dt><dd>{{ $patient->destination_country }}</dd></div>
                    <div><dt class="text-xs text-ink/40 uppercase tracking-wide mb-0.5">Manpower Agency</dt><dd>{{ $patient->manpower_agency ?? "—" }}</dd></div>
                    <div class="col-span-2"><dt class="text-xs text-ink/40 uppercase tracking-wide mb-0.5">Address</dt><dd>{{ $patient->address }}</dd></div>
                </dl>
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg mb-4 text-ink">Documents</h3>
                <div class="space-y-2 mb-4">
                    @forelse ($patient->documents as $doc)
                        <div class="flex items-center justify-between text-sm border border-line rounded-lg p-3">
                            <div>
                                <span class="font-medium">{{ $doc->document_type }}</span>
                                <span class="text-ink/50">— {{ $doc->file_name }} (v{{ $doc->version }})</span>
                                <span class="ml-2"><x-status-badge :status="$doc->verification_status" /></span>
                            </div>
                            <div class="flex gap-3">
                                <a href="{{ route('documents.download', $doc) }}" class="text-primary-600 text-xs hover:underline">Download</a>
                                @if($doc->verification_status === 'pending')
                                    <form method="POST" action="{{ route('documents.verify', $doc) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="verification_status" value="verified">
                                        <button class="text-status-fit text-xs hover:underline">Verify</button>
                                    </form>
                                    <form method="POST" action="{{ route('documents.verify', $doc) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="verification_status" value="rejected">
                                        <button class="text-status-unfit text-xs hover:underline">Reject</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-ink/40">No documents uploaded yet.</p>
                    @endforelse
                </div>
                <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="flex gap-2 items-end flex-wrap">
                    @csrf
                    <input type="hidden" name="documentable_type" value="patient">
                    <input type="hidden" name="documentable_id" value="{{ $patient->id }}">
                    <div>
                        <label class="block text-xs text-ink/50 mb-1">Document Type</label>
                        <select name="document_type" class="rounded-lg border-line text-sm" required>
                            <option value="passport">Passport</option>
                            <option value="national_id">National ID</option>
                            <option value="lab_report">Lab Report</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-ink/50 mb-1">File</label>
                        <input type="file" name="file" class="text-sm" required>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-xs font-semibold hover:bg-primary-700 transition">Upload</button>
                </form>
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg mb-4 text-ink">Timeline</h3>
                <ul class="space-y-3">
                    @forelse ($events as $event)
                        <li class="flex gap-4 text-sm border-l-2 border-primary-600/30 pl-4">
                            <span class="text-ink/40 whitespace-nowrap font-mono text-xs">{{ \Carbon\Carbon::parse($event["date"])->format("Y-m-d H:i") }}</span>
                            <span>{{ $event["label"] }}</span>
                        </li>
                    @empty
                        <li class="text-ink/40 text-sm">No events yet.</li>
                    @endforelse
                </ul>
            </div>
            @foreach ($medicalCases as $case)
                <div class="bg-white border border-line rounded-xl p-6">
                    <h3 class="font-serif font-semibold text-lg mb-1 text-ink">Medical Case #{{ $case->id }}</h3>
                    <div class="mb-4"><x-status-badge :status="$case->status" /></div>
                    <div class="space-y-2 mb-4">
                        @forelse ($case->notes as $note)
                            <div class="text-sm border-l-2 border-line pl-3">
                                <span class="text-xs uppercase text-ink/40">{{ $note->type }}</span> —
                                <span class="text-xs text-ink/40">{{ $note->user->name ?? 'Unknown' }}, {{ $note->created_at->format('Y-m-d H:i') }}</span>
                                <p>{{ $note->content }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-ink/30">No notes yet.</p>
                        @endforelse
                    </div>
                    <form method="POST" action="{{ route('medical-case-notes.store', $case) }}" class="space-y-2">
                        @csrf
                        <select name="type" class="rounded-lg border-line text-sm">
                            <option value="administrative">Administrative</option>
                            <option value="medical">Medical</option>
                            <option value="review">Review</option>
                        </select>
                        <textarea name="content" rows="2" class="block w-full rounded-lg border-line text-sm" placeholder="Add a note..." required></textarea>
                        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-xs font-semibold hover:bg-primary-700 transition">Add Note</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
