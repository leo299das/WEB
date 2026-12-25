@extends('layouts.app')

@section('title', 'About Daxton ITSS — Since 2021 · Pune & Satara')

@section('content')
<section class="bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 border-b border-white/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-5">[ About ] · Est. {{ $company['since'] }}</span>
        <h1 class="font-display text-4xl sm:text-7xl font-bold leading-[0.95] max-w-4xl">
            Engineering Enterprise AI &amp; <span class="font-serif-accent text-crimson font-normal">Workforce</span> Intelligence.
        </h1>
        <p class="mt-6 text-base sm:text-lg text-white/70 max-w-2xl leading-relaxed">
            {{ $company['legal_name'] }} is an Indian technology engineering firm specializing in high-reliability enterprise AI, Zero-Trust cloud resilience, and proprietary SaaS platforms built for global BPOs and MNCs.
        </p>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-7">
                <div class="img-reveal aspect-[16/10] bg-stone">
                    <img src="{{ asset('images/team-studio.jpg') }}" alt="Daxton ITSS Engineering Team" class="h-full w-full object-cover">
                </div>
            </div>
            <div class="lg:col-span-5 space-y-6" data-reveal>
                <div class="flex items-center gap-4 border-l-2 border-crimson pl-5">
                    <img src="{{ asset('images/logo01.png') }}" alt="Daxton ITSS Transparent Logo" class="h-11 w-11 object-contain shrink-0">
                    <div>
                        <span class="font-mono-tech text-[10px] uppercase text-muted block mb-0.5">Legal Entity</span>
                        <div class="font-display text-xl font-bold leading-tight">{{ $company['legal_name'] }}</div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="border border-ink/15 bg-white p-5">
                        <span class="font-mono-tech text-[10px] uppercase text-crimson block mb-1">CIN</span>
                        <div class="font-mono-tech text-xs font-semibold break-all">{{ $company['cin'] }}</div>
                    </div>
                    <div class="border border-ink/15 bg-white p-5">
                        <span class="font-mono-tech text-[10px] uppercase text-crimson block mb-1">GSTIN</span>
                        <div class="font-mono-tech text-xs font-semibold break-all">{{ $company['gst'] }}</div>
                    </div>
                </div>
                @foreach($company['offices'] as $office)
                    <div class="border border-ink/15 bg-white p-5">
                        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">{{ $office['label'] }}</span>
                        <p class="text-sm leading-relaxed text-ink/85">{{ $office['address'] }}</p>
                        <p class="mt-2 font-mono-tech text-[10px] text-muted">{{ $office['coords'] }} · {{ $office['hours'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-20 pt-16 border-t border-ink/15 grid grid-cols-1 md:grid-cols-3 gap-8" data-stagger>
            <div data-stagger-item class="border-t-2 border-crimson pt-5">
                <span class="font-mono-tech text-[10px] uppercase text-muted">01 / Principle</span>
                <h2 class="mt-2 font-display text-2xl font-bold">Proprietary IP First</h2>
                <p class="mt-2 text-sm text-muted leading-relaxed">Instead of reselling black-box tools, we build and own ManPlanDx, DaxaTrail, DsynQ 360, and QualDX powered by Appi AI.</p>
            </div>
            <div data-stagger-item class="border-t-2 border-ink pt-5">
                <span class="font-mono-tech text-[10px] uppercase text-muted">02 / Principle</span>
                <h2 class="mt-2 font-display text-2xl font-bold">Zero-Trust by Default</h2>
                <p class="mt-2 text-sm text-muted leading-relaxed">Every AI copilot, API pipeline, and web platform ships tenant-isolated, OWASP-hardened, and audit-ready for ISO 27001 &amp; SOC 2.</p>
            </div>
            <div data-stagger-item class="border-t-2 border-ink pt-5">
                <span class="font-mono-tech text-[10px] uppercase text-muted">03 / Principle</span>
                <h2 class="mt-2 font-display text-2xl font-bold">Global Reach, Local Heart</h2>
                <p class="mt-2 text-sm text-muted leading-relaxed">Headquartered in Pune with deep engineering roots in Satara, supporting MNCs, BPOs, and fast-growing SMBs worldwide.</p>
            </div>
        </div>

        {{-- Campus Photo Pair --}}
        <div class="mt-20 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="img-reveal aspect-[4/3] bg-stone">
                <img src="{{ asset('images/office-exterior.jpg') }}" alt="Maharashtra Engineering Office" class="h-full w-full object-cover">
            </div>
            <div class="img-reveal aspect-[4/3] bg-stone">
                <img src="{{ asset('images/culture-whiteboard.jpg') }}" alt="System Architecture Session" class="h-full w-full object-cover">
            </div>
        </div>
    </div>
</section>
@endsection
