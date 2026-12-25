@extends('layouts.app')

@section('title', 'Impact & Case Studies — Daxton ITSS')

@section('content')
<section class="bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 border-b border-white/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">[ Impact ] · Case Studies</span>
        <h1 class="font-display text-4xl sm:text-7xl font-bold leading-[0.95] max-w-4xl">
            Outcomes measured in <span class="font-serif-accent text-crimson font-normal">real margins.</span>
        </h1>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12 grid grid-cols-1 md:grid-cols-2 gap-10" data-stagger>
        @foreach($caseStudies as $cs)
            <article data-stagger-item class="border border-ink/15 bg-white overflow-hidden group">
                <div class="img-reveal aspect-[16/10] bg-stone">
                    <img src="{{ asset($cs['image']) }}" alt="{{ $cs['product'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                </div>
                <div class="p-8">
                    <div class="flex items-center justify-between font-mono-tech text-[10px] uppercase">
                        <span class="text-crimson font-semibold">{{ $cs['product'] }} · {{ $cs['client_type'] }}</span>
                        <span class="font-bold text-ink">{{ $cs['metric'] }}</span>
                    </div>
                    <h2 class="mt-3 font-display text-2xl font-bold leading-snug">{{ $cs['headline'] }}</h2>
                    <p class="mt-3 text-sm text-muted leading-relaxed">{{ $cs['summary'] }}</p>
                    <a href="{{ route('products.show', $cs['slug']) }}" class="mt-6 inline-flex items-center gap-2 font-mono-tech text-[11px] uppercase font-semibold text-ink hover:text-crimson transition">Explore {{ $cs['product'] }} →</a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
