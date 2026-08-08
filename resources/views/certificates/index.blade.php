<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Medical Decisions</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Doctor Review & Certificates</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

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
                <h3 class="font-serif font-semibold text-lg mb-4 text-ink">Pending Doctor Review</h3>
                <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Patient</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Blood Group</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">HIV</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">X-Ray</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Flagged</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Decision</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($pendingReview as $result)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium">{{ $result->patient->full_name }}</td>
                                <td class="px-4 py-3 text-sm">{{ $result->blood_group }}</td>
                                <td class="px-4 py-3 text-sm">{{ $result->hiv }}</td>
                                <td class="px-4 py-3 text-sm">{{ $result->xray_findings }}</td>
                                <td class="px-4 py-3">
                                    @if ($result->flagged_abnormal)
                                        <x-status-badge status="unfit" />
                                    @else
                                        <x-status-badge status="fit" />
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route("certificates.store", $result->id) }}" class="space-y-2">
                                        @csrf
                                        <textarea name="reason" rows="2" class="block w-full rounded-lg border-line text-xs focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4" placeholder="Reason (required for reject / further exam)"></textarea>
                                        <div class="flex gap-2">
                                            <button type="submit" name="status" value="fit" class="px-3 py-1.5 bg-status-fit text-white rounded-lg text-xs font-semibold hover:opacity-90 transition">Approve (Fit)</button>
                                            <button type="submit" name="status" value="unfit" class="px-3 py-1.5 bg-status-unfit text-white rounded-lg text-xs font-semibold hover:opacity-90 transition">Reject (Unfit)</button>
                                            <button type="submit" name="status" value="requires_review" class="px-3 py-1.5 bg-status-pending text-white rounded-lg text-xs font-semibold hover:opacity-90 transition">Further Exam</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-empty-state message="No results awaiting review." /></td></tr>
                        @endforelse
                    </tbody>
                </table></div>
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg mb-4 text-ink">Issued Certificates</h3>
                <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Certificate No.</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Patient</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Status</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Reason</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Issue Date</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Expiry</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($certificates as $cert)
                            <tr class="hover:bg-paper-2/50 transition">
                                <td class="px-4 py-3 font-mono text-xs text-ink/70">{{ $cert->certificate_number ?? "—" }}</td>
                                <td class="px-4 py-3 text-sm font-medium">{{ $cert->patient->full_name }}</td>
                                <td class="px-4 py-3">
                                    <x-status-badge :status="$cert->status" />
                                </td>
                                <td class="px-4 py-3 text-xs text-ink/50">{{ $cert->reason ?? "—" }}</td>
                                <td class="px-4 py-3 text-sm text-ink/60">{{ $cert->issue_date }}</td>
                                <td class="px-4 py-3 text-sm text-ink/60">{{ $cert->expiry_date }}</td>
                                <td class="px-4 py-3 space-x-2">
                                    @if ($cert->pdf_path)
                                        <a href="{{ route('certificates.download', $cert) }}" class="text-primary-600 underline text-xs">Download</a>
                                    @else
                                        <span class="text-xs text-ink/30">{{ $cert->status === 'fit' ? 'Generating...' : 'N/A' }}</span>
                                    @endif
                                    @if ($cert->lifecycle_status !== 'revoked')
                                        <button
                                            type="button"
                                            x-data=""
                                            x-on:click="$dispatch('open-modal', 'revoke-certificate-{{ $cert->id }}')"
                                            class="text-status-unfit underline text-xs"
                                        >Revoke</button>

                                        <x-modal name="revoke-certificate-{{ $cert->id }}" focusable>
                                            <form method="POST" action="{{ route('certificates.revoke', $cert) }}" class="p-6">
                                                @csrf
                                                <h2 class="font-serif text-lg font-semibold text-ink">
                                                    Revoke Certificate {{ $cert->certificate_number ?? '' }}?
                                                </h2>
                                                <p class="mt-1 text-sm text-ink/60">
                                                    This will mark the certificate as revoked. This action is logged and cannot be undone.
                                                </p>
                                                <div class="mt-4">
                                                    <x-input-label for="revocation_reason_{{ $cert->id }}" value="Revocation Reason" />
                                                    <textarea
                                                        id="revocation_reason_{{ $cert->id }}"
                                                        name="revocation_reason"
                                                        rows="3"
                                                        required
                                                        class="mt-1 block w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4"
                                                        placeholder="Explain why this certificate is being revoked"
                                                    ></textarea>
                                                </div>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <x-secondary-button type="button" x-on:click="$dispatch('close')">
                                                        Cancel
                                                    </x-secondary-button>
                                                    <x-danger-button type="submit">
                                                        Revoke Certificate
                                                    </x-danger-button>
                                                </div>
                                            </form>
                                        </x-modal>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-empty-state message="No certificates issued yet." /></td></tr>
                        @endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
</x-app-layout>

