<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FEMEMS - Foreign Employment Medical Examination Management System</title>
    @vite("resources/css/app.css")
</head>
<body class="bg-paper font-sans text-ink">

    <header class="border-b border-line">
        <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
            <div>
                <p class="font-serif text-lg font-semibold text-ink tracking-tight">FEMEMS</p>
                <p class="text-[11px] text-ink/50 uppercase tracking-widest">Foreign Employment Medical Examination</p>
            </div>
            <nav class="flex items-center gap-6 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-ink/70 hover:text-ink">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-ink/70 hover:text-ink">Log in</a>
                    <a href="{{ route('clinics.apply') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        Apply as a Clinic
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <section class="max-w-6xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-3">Government-Aligned Medical Certification</p>
                <h1 class="font-serif text-4xl md:text-5xl font-semibold text-ink leading-tight mb-6">
                    Medical clearance for foreign employment, done right.
                </h1>
                <p class="text-ink/60 text-base leading-relaxed mb-8 max-w-md">
                    FEMEMS coordinates patient intake, lab testing, doctor review, and certificate
                    issuance for migrant worker medical examinations, with a verifiable digital
                    record at every step.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg text-sm font-medium transition">
                        Register as Patient
                    </a>
                    <a href="{{ route('login') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg text-sm font-medium transition">
                        Staff Login
                    </a>
                    <a href="{{ route('clinics.apply') }}" class="bg-white border border-line hover:bg-paper-2 text-ink px-6 py-3 rounded-lg text-sm font-medium transition">
                        Apply as a Clinic
                    </a>
                </div>
            </div>
            <div class="bg-white border border-line rounded-xl p-8">
                <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-4">How it works</p>
                <ol class="space-y-5">
                    <li class="flex gap-4">
                        <span class="font-mono text-xs text-ink/40 mt-0.5">01</span>
                        <div>
                            <p class="text-sm font-medium text-ink">Patient registration & booking</p>
                            <p class="text-xs text-ink/50 mt-0.5">Clinics register patients and schedule appointments.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="font-mono text-xs text-ink/40 mt-0.5">02</span>
                        <div>
                            <p class="text-sm font-medium text-ink">Lab & X-ray testing</p>
                            <p class="text-xs text-ink/50 mt-0.5">Results are recorded and flagged for review.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="font-mono text-xs text-ink/40 mt-0.5">03</span>
                        <div>
                            <p class="text-sm font-medium text-ink">Doctor review & decision</p>
                            <p class="text-xs text-ink/50 mt-0.5">A licensed doctor issues a fit / unfit determination.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="font-mono text-xs text-ink/40 mt-0.5">04</span>
                        <div>
                            <p class="text-sm font-medium text-ink">Certificate issued & verifiable</p>
                            <p class="text-xs text-ink/50 mt-0.5">A QR-coded certificate can be verified by anyone, anytime.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section class="border-t border-line bg-paper-2">
            <div class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-3 gap-8">
                <div>
                    <p class="font-serif text-lg font-semibold text-ink mb-2">Verifiable certificates</p>
                    <p class="text-sm text-ink/60 leading-relaxed">Every certificate carries a unique number and QR code that can be checked instantly against our public verification page.</p>
                </div>
                <div>
                    <p class="font-serif text-lg font-semibold text-ink mb-2">Full audit trail</p>
                    <p class="text-sm text-ink/60 leading-relaxed">Every decision, document, and status change is logged, immutable, filterable, and available to authorized staff.</p>
                </div>
                <div>
                    <p class="font-serif text-lg font-semibold text-ink mb-2">Clinic onboarding</p>
                    <p class="text-sm text-ink/60 leading-relaxed">Medical clinics can apply directly, upload licensing documents, and get reviewed and approved by our admin team.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-line">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-ink/40">
            <p>&copy; {{ date('Y') }} FEMEMS - Foreign Employment Medical Examination Management System</p>
            <p>Have a certificate to verify? Use the QR code printed on it, or the link provided with it.</p>
        </div>
    </footer>

</body>
</html>
