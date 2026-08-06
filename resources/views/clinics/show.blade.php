<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $clinic->name }}</h2>
    </x-slot>
    <div class="py-6 max-w-4xl mx-auto sm:px-6 space-y-6">
        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow rounded p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-lg">Application Details</h3>
                <span @class([
                    'px-3 py-1 rounded text-xs font-semibold',
                    'bg-yellow-100 text-yellow-800' => in_array($clinic->status, ['submitted', 'under_review']),
                    'bg-green-100 text-green-800' => in_array($clinic->status, ['approved', 'active']),
                    'bg-red-100 text-red-800' => in_array($clinic->status, ['suspended', 'revoked']),
                ])>{{ str_replace('_', ' ', $clinic->status) }}</span>
            </div>
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div><dt class="text-gray-500">Registration Number</dt><dd>{{ $clinic->registration_number }}</dd></div>
                <div><dt class="text-gray-500">License Number</dt><dd>{{ $clinic->license_number }}</dd></div>
                <div><dt class="text-gray-500">License Expiry</dt><dd>{{ optional($clinic->license_expiry_date)->format('Y-m-d') }}</dd></div>
                <div><dt class="text-gray-500">Contact Person</dt><dd>{{ $clinic->contact_person_name }} ({{ $clinic->contact_person_position }})</dd></div>
                <div><dt class="text-gray-500">Phone</dt><dd>{{ $clinic->contact_number }}</dd></div>
                <div><dt class="text-gray-500">Email</dt><dd>{{ $clinic->email }}</dd></div>
                <div class="col-span-2"><dt class="text-gray-500">Address</dt><dd>{{ $clinic->address }}</dd></div>
            </dl>
        </div>

        <div class="bg-white shadow rounded p-6">
            <h3 class="font-semibold text-lg mb-4">Documents</h3>
            <div class="space-y-2 mb-4">
                @forelse ($clinic->documents as $doc)
                    <div class="flex items-center justify-between text-sm border rounded p-2">
                        <div>
                            <span class="font-medium">{{ $doc->document_type }}</span>
                            <span class="text-gray-500">— {{ $doc->file_name }}</span>
                            <span @class([
                                'ml-2 px-2 py-0.5 rounded text-xs',
                                'bg-yellow-100 text-yellow-800' => $doc->verification_status === 'pending',
                                'bg-green-100 text-green-800' => $doc->verification_status === 'verified',
                                'bg-red-100 text-red-800' => $doc->verification_status === 'rejected',
                            ])>{{ $doc->verification_status }}</span>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('documents.download', $doc) }}" class="text-indigo-600 text-xs hover:underline">Download</a>
                            @if($doc->verification_status === 'pending')
                                <form method="POST" action="{{ route('documents.verify', $doc) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="verification_status" value="verified">
                                    <button class="text-green-600 text-xs hover:underline">Verify</button>
                                </form>
                                <form method="POST" action="{{ route('documents.verify', $doc) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="verification_status" value="rejected">
                                    <button class="text-red-600 text-xs hover:underline">Reject</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">No documents submitted yet.</p>
                @endforelse
            </div>
            <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="flex gap-2 items-end flex-wrap">
                @csrf
                <input type="hidden" name="documentable_type" value="clinic">
                <input type="hidden" name="documentable_id" value="{{ $clinic->id }}">
                <div>
                    <label class="block text-xs text-gray-500">Document Type</label>
                    <select name="document_type" class="rounded border-gray-300 text-sm" required>
                        <option value="registration_certificate">Registration Certificate</option>
                        <option value="medical_license">Medical License</option>
                        <option value="government_approval">Government Approval</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500">File</label>
                    <input type="file" name="file" class="text-sm" required>
                </div>
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded text-xs hover:bg-indigo-700">Upload</button>
            </form>
        </div>

        <div class="bg-white shadow rounded p-6">
            <h3 class="font-semibold text-lg mb-4">Change Status</h3>
            <form method="POST" action="{{ route('clinics.status', $clinic) }}" class="flex gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="border rounded text-sm px-2 py-1">
                    @foreach (['submitted', 'under_review', 'approved', 'active', 'suspended', 'revoked'] as $status)
                        <option value="{{ $status }}" @selected($clinic->status === $status)>{{ str_replace('_', ' ', $status) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="text-sm bg-gray-800 text-white px-3 py-1 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>
