@extends('layouts.app')

@section('title', 'Workforce Intelligence Suite — Daxton ITSS Platforms')

@section('content')
<section class="bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 border-b border-white/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">[ Platforms ] · Proprietary SaaS IP</span>
        <h1 class="font-display text-4xl sm:text-7xl font-bold leading-[0.95] max-w-4xl">
            Four platforms. One unified <span class="font-serif-accent text-crimson font-normal">control plane.</span>
        </h1>
        <p class="mt-6 text-base text-white/70 max-w-2xl leading-relaxed">
            Built in-house by Daxton ITSS for high-compliance BPOs, contact centers, and enterprise operations teams—deployed as multi-tenant SaaS or VPC-isolated enterprise editions.
        </p>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12 space-y-16">
        @foreach($products as $idx => $p)
            <article class="grid grid-cols-1 lg:grid-cols-12 border border-ink/15 bg-white overflow-hidden" data-reveal>
                <div class="lg:col-span-6 img-reveal bg-ink min-h-[280px] {{ $idx % 2 === 1 ? 'lg:order-2' : '' }}">
                    <img src="{{ asset($p['image']) }}" alt="{{ $p['name'] }}" class="h-full w-full object-cover">
                </div>
                <div class="lg:col-span-6 p-8 sm:p-12 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 font-mono-tech text-[10px] uppercase">
                            <span class="bg-crimson text-white px-2.5 py-1">{{ $p['index'] }}</span>
                            <span class="text-muted">{{ $p['status'] }}</span>
                        </div>
                        <h2 class="mt-4 font-display text-4xl sm:text-5xl font-bold">{{ $p['name'] }}</h2>
                        <p class="mt-2 font-mono-tech text-[11px] uppercase text-crimson">{{ $p['badge'] }}</p>
                        <p class="mt-4 text-sm sm:text-base text-muted leading-relaxed">{{ $p['summary'] }}</p>
                        <ul class="mt-6 space-y-2 text-xs sm:text-sm text-ink/80">
                            @foreach($p['highlights'] as $h)
                                <li class="flex items-start gap-2.5"><span class="text-crimson font-bold">—</span><span>{{ $h }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('products.show', $p['slug']) }}" class="bg-ink text-paper px-6 py-3.5 font-mono-tech text-[11px] uppercase font-semibold hover:bg-crimson transition">Explore {{ $p['name'] }} →</a>
                        <a href="{{ route('contact') }}" class="border border-ink/25 px-6 py-3.5 font-mono-tech text-[11px] uppercase hover:border-ink transition">Request Demo</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
