@extends('layouts.app')

@section('title', $product['name'] . ' — Daxton ITSS')

@section('content')
<section class="relative bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 overflow-hidden">
    <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="absolute inset-0 h-full w-full object-cover opacity-35">
    <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/75 to-ink/80"></div>
    <div class="relative z-10 mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <a href="{{ route('products.index') }}" class="font-mono-tech text-[11px] uppercase text-white/60 hover:text-crimson transition">← All SaaS Platforms</a>
        <div class="mt-6 flex flex-wrap items-center gap-3 font-mono-tech text-[10px] uppercase">
            <span class="bg-crimson text-white px-2.5 py-1">{{ $product['status'] }}</span>
            <span class="text-white/65">{{ $product['badge'] }}</span>
        </div>
        <h1 class="mt-4 font-display text-4xl sm:text-7xl font-bold leading-none">{{ $product['name'] }}</h1>
        <p class="mt-5 text-base sm:text-lg text-white/75 max-w-2xl leading-relaxed">{{ $product['summary'] }}</p>

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-6 border-t border-white/15 pt-8">
            @foreach($product['metrics'] as $m)
                <div>
                    <div class="font-display text-3xl font-bold text-white">{{ $m['k'] }}</div>
                    <div class="mt-1 font-mono-tech text-[10px] uppercase text-white/55">{{ $m['v'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-8">
            <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">Platform Modules</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6" data-stagger>
                @foreach($product['modules'] as $i => $mod)
                    <div data-stagger-item class="border border-ink/15 bg-white p-7">
                        <span class="font-mono-tech text-[10px] text-crimson">M0{{ $i + 1 }}</span>
                        <h2 class="mt-2 font-display text-xl font-bold">{{ $mod['title'] }}</h2>
                        <p class="mt-2 text-sm text-muted leading-relaxed">{{ $mod['desc'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-14">
                <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">FAQs</span>
                <div class="divide-y divide-ink/15 border-y border-ink/15">
                    @foreach($product['faqs'] as $faq)
                        <div>
                            <button type="button" data-faq-btn class="w-full py-5 flex items-center justify-between gap-4 text-left font-display text-lg font-bold cursor-pointer hover:text-crimson transition">
                                <span>{{ $faq['q'] }}</span>
                                <span data-faq-icon class="text-crimson text-xl leading-none transition-transform duration-300">+</span>
                            </button>
                            <div class="hidden pb-5 text-sm text-muted leading-relaxed">{{ $faq['a'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-ink text-paper p-7">
                <span class="font-mono-tech text-[10px] uppercase text-crimson block mb-3">Deploy {{ $product['name'] }}</span>
                <p class="text-sm text-white/70 leading-relaxed">Available as managed cloud SaaS or tenant-isolated deployment inside your AWS, Azure, or GCP environment.</p>
                <a href="{{ route('contact') }}" class="mt-6 block text-center bg-crimson py-3.5 font-mono-tech text-[11px] font-semibold uppercase tracking-wider text-white hover:bg-white hover:text-ink transition">
                    Schedule Live Walkthrough ↗
                </a>
            </div>
            <div class="border border-ink/15 bg-white p-7">
                <span class="font-mono-tech text-[10px] uppercase text-muted block mb-2">Next Platform</span>
                <a href="{{ route('products.show', $nextProduct['slug']) }}" class="font-display text-2xl font-bold hover:text-crimson transition">{{ $nextProduct['name'] }} →</a>
                <p class="mt-1 text-xs text-muted">{{ $nextProduct['badge'] }}</p>
            </div>
        </aside>
    </div>
</section>
@endsection
