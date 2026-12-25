@extends('layouts.app')

@section('title', 'Careers — Daxton ITSS')

@section('content')
<section class="bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 border-b border-white/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">[ Careers ] · Build With Us</span>
        <h1 class="font-display text-4xl sm:text-7xl font-bold leading-[0.95] max-w-4xl">
            Ship systems that <span class="font-serif-accent text-crimson font-normal">matter.</span>
        </h1>
        <p class="mt-6 text-base text-white/70 max-w-2xl leading-relaxed">
            Join engineers, AI architects, and designers across Pune and Satara building proprietary enterprise SaaS and next-generation digital experiences.
        </p>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <div class="divide-y divide-ink/15 border-y border-ink/15">
            @foreach($careers as $job)
                <div class="py-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center hover:bg-white px-4 -mx-4 transition">
                    <div class="lg:col-span-5">
                        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">{{ $job['team'] }} · {{ $job['type'] }}</span>
                        <h2 class="mt-1 font-display text-2xl font-bold">{{ $job['role'] }}</h2>
                        <div class="mt-1 font-mono-tech text-[11px] text-muted">{{ $job['location'] }}</div>
                    </div>
                    <p class="lg:col-span-5 text-sm text-muted leading-relaxed">{{ $job['summary'] }}</p>
                    <div class="lg:col-span-2 lg:text-right">
                        <button type="button" data-apply-role="{{ $job['role'] }}" class="bg-ink text-paper px-5 py-3 font-mono-tech text-[10px] uppercase font-semibold hover:bg-crimson transition cursor-pointer">
                            Apply Now ↗
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Application Modal --}}
<div id="career-modal" class="hidden fixed inset-0 z-[130] bg-ink/85 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 sm:p-9 relative">
        <button type="button" data-career-close class="absolute top-5 right-5 text-ink/50 hover:text-ink text-lg">✕</button>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">Direct Application</span>
        <h3 id="career-role-title" class="mt-1 font-display text-2xl font-bold">Role</h3>

        <form action="{{ route('careers.apply') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="role" id="career-role-input" value="">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="name" required placeholder="Full Name *" class="border border-ink/25 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
                <input type="email" name="email" required placeholder="Email Address *" class="border border-ink/25 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="tel" name="phone" required placeholder="Phone / WhatsApp *" class="border border-ink/25 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
                <input type="text" name="city" placeholder="City (e.g. Pune, Satara)" class="border border-ink/25 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="graduation_degree" placeholder="Degree (e.g. B.E. CS)" class="border border-ink/25 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
                <input type="text" name="experience" placeholder="Experience (e.g. 2 yrs)" class="border border-ink/25 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
            </div>
            <div>
                <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Upload Resume (PDF / DOC / DOCX · max 5MB)</label>
                <input type="file" name="resume" accept=".pdf,.doc,.docx" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            </div>
            <input type="url" name="portfolio_url" placeholder="LinkedIn / GitHub / Portfolio URL" class="w-full border border-ink/25 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
            <textarea name="note" rows="3" placeholder="Short note about what you have built..." class="w-full border border-ink/25 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none"></textarea>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3.5 font-mono-tech text-[11px] font-semibold uppercase tracking-wider hover:bg-ink transition cursor-pointer">Submit Application</button>
        </form>
    </div>
</div>
@endsection
