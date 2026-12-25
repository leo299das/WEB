@extends('layouts.app')

@section('title', $service['title'] . ' — Daxton ITSS')

@section('content')
<section class="relative bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 overflow-hidden">
    <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" class="absolute inset-0 h-full w-full object-cover opacity-30">
    <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/75 to-ink/80"></div>
    <div class="relative z-10 mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <a href="{{ route('home') }}#capabilities" class="font-mono-tech text-[11px] uppercase text-white/60 hover:text-crimson transition">← All Capabilities</a>
        <div class="mt-6 flex items-center gap-3 font-mono-tech text-[11px] uppercase text-crimson font-semibold">
            <span>{{ $service['index'] }}</span><span>·</span><span>{{ $service['eyebrow'] }}</span>
        </div>
        <h1 class="mt-3 font-display text-4xl sm:text-6xl font-bold leading-[0.98] max-w-4xl">{{ $service['hero_headline'] }}</h1>
        <p class="mt-5 text-base text-white/75 max-w-2xl leading-relaxed">{{ $service['hero_summary'] }}</p>

        <div class="mt-12 grid grid-cols-1 sm:grid-cols-3 gap-6 border-t border-white/15 pt-8">
            @foreach($service['outcomes'] as $out)
                <div>
                    <div class="font-display text-4xl font-bold text-white">{{ $out['metric'] }}</div>
                    <div class="mt-1 font-mono-tech text-[10px] uppercase text-white/55">{{ $out['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-8">
                <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">Core Capabilities</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6" data-stagger>
                    @foreach($service['capabilities'] as $i => $cap)
                        <div data-stagger-item class="border border-ink/15 bg-white p-7 hover:border-ink transition">
                            <span class="font-mono-tech text-[10px] text-crimson">0{{ $i + 1 }}</span>
                            <h2 class="mt-2 font-display text-xl font-bold">{{ $cap['title'] }}</h2>
                            <p class="mt-2 text-sm text-muted leading-relaxed">{{ $cap['desc'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-16">
                    <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">Frequently Asked Questions</span>
                    <div class="divide-y divide-ink/15 border-y border-ink/15">
                        @foreach($service['faqs'] as $faq)
                            <div>
                                <button type="button" data-faq-btn class="w-full py-5 flex items-center justify-between gap-4 text-left font-display text-lg font-bold cursor-pointer hover:text-crimson transition">
                                    <span>{{ $faq['q'] }}</span>
                                    <span data-faq-icon class="text-crimson text-xl leading-none transition-transform duration-300">+</span>
                                </button>
                                <div class="hidden pb-5 text-sm text-muted leading-relaxed max-w-2xl">{{ $faq['a'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-ink text-paper p-7">
                    <span class="font-mono-tech text-[10px] uppercase text-crimson block mb-3">Technology Stack</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach($service['stack'] as $tech)
                            <span class="border border-white/20 px-3 py-1.5 font-mono-tech text-[10px] uppercase text-white/85">{{ $tech }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('contact') }}" class="mt-7 block text-center bg-crimson py-3.5 font-mono-tech text-[11px] font-semibold uppercase tracking-wider text-white hover:bg-white hover:text-ink transition">
                        Consult an Architect ↗
                    </a>
                </div>

                <div class="border border-ink/15 bg-white p-7">
                    <span class="font-mono-tech text-[10px] uppercase text-muted block mb-3">Next Practice</span>
                    <a href="{{ route('services.show', $nextService['slug']) }}" class="group block">
                        <div class="font-display text-2xl font-bold group-hover:text-crimson transition">{{ $nextService['title'] }} →</div>
                        <p class="mt-1.5 text-xs text-muted">{{ $nextService['tagline'] }}</p>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
