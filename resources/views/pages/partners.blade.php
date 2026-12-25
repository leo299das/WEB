@extends('layouts.app')

@section('title', 'Partners — Daxton ITSS')

@section('content')
<section class="bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 border-b border-white/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">[ Ecosystem ] · Cloud &amp; Channel</span>
        <h1 class="font-display text-4xl sm:text-7xl font-bold leading-[0.95] max-w-4xl">
            Hyperscale clouds &amp; <span class="font-serif-accent text-crimson font-normal">strategic</span> allies.
        </h1>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-stagger>
            @foreach($cloudPartners as $cp)
                <div data-stagger-item class="border border-ink/15 bg-white p-8 flex flex-col justify-between">
                    <div>
                        <span class="inline-block bg-crimson text-white font-mono-tech text-xs font-semibold uppercase px-3 py-1">{{ $cp['short'] }}</span>
                        <h2 class="mt-5 font-display text-2xl font-bold">{{ $cp['name'] }}</h2>
                        <div class="mt-1 font-mono-tech text-[10px] uppercase text-crimson">{{ $cp['focus'] }}</div>
                        <p class="mt-4 text-sm text-muted leading-relaxed">{{ $cp['description'] }}</p>
                    </div>
                    <a href="{{ route('contact') }}" class="mt-8 font-mono-tech text-[11px] uppercase font-semibold hover:text-crimson transition">Consult on {{ $cp['short'] }} →</a>
                </div>
            @endforeach
        </div>

        <div class="mt-14 bg-ink text-paper p-8 sm:p-14 flex flex-col md:flex-row items-start md:items-center justify-between gap-8" data-reveal>
            <div class="max-w-2xl">
                <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">{{ $company['channel_partner']['label'] }}</span>
                <h2 class="mt-2 font-display text-3xl sm:text-4xl font-bold">{{ $company['channel_partner']['name'] }} — Global Distribution Partner</h2>
                <p class="mt-3 text-sm text-white/70 leading-relaxed">{{ $company['channel_partner']['description'] }}</p>
            </div>
            <a href="{{ $company['channel_partner']['url'] }}" target="_blank" rel="noopener" class="shrink-0 bg-crimson px-7 py-4 font-mono-tech text-[11px] font-semibold uppercase tracking-wider text-white hover:bg-white hover:text-ink transition">Visit Sumwave.ai ↗</a>
        </div>
    </div>
</section>
@endsection
