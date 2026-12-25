@extends('layouts.app')

@section('title', 'SMB & Growth Services — Daxton ITSS')

@section('content')
<section class="bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 border-b border-white/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">[ Growth Track ] · SMB Services</span>
        <h1 class="font-display text-4xl sm:text-7xl font-bold leading-[0.95] max-w-4xl">
            Enterprise-grade craft for <span class="font-serif-accent text-crimson font-normal">ambitious</span> brands.
        </h1>
        <p class="mt-6 text-base text-white/70 max-w-2xl leading-relaxed">
            Websites, custom software, SEO, digital growth, managed IT, and advisory—built by the same architects who run mission-critical enterprise systems.
        </p>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12 space-y-8">
        @foreach($smbServices as $idx => $s)
            <div id="{{ $s['slug'] }}" class="scroll-mt-28 border border-ink/15 bg-white p-8 sm:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start" data-reveal>
                <div class="lg:col-span-5">
                    <span class="font-mono-tech text-xs text-crimson font-semibold">0{{ $idx + 1 }} · {{ $s['tag'] }}</span>
                    <h2 class="mt-2 font-display text-3xl font-bold">{{ $s['title'] }}</h2>
                    <p class="mt-3 text-sm text-muted leading-relaxed">{{ $s['desc'] }}</p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 bg-ink text-paper px-5 py-3 font-mono-tech text-[10px] uppercase font-semibold hover:bg-crimson transition">Request Proposal ↗</a>
                </div>
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($s['deliverables'] as $del)
                        <div class="border border-ink/10 bg-paper p-5 text-sm font-medium flex items-center gap-3">
                            <span class="h-2 w-2 bg-crimson shrink-0"></span>
                            <span>{{ $del }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
