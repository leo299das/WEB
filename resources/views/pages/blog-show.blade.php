@extends('layouts.app')

@section('title', $blog->title . ' — Daxton ITSS Blog')

@section('content')
<section class="bg-ink text-paper pt-28 sm:pt-36 pb-12 sm:pb-16 border-b border-white/10">
    <div class="mx-auto max-w-4xl px-5 sm:px-8">
        <a href="{{ route('blog.index') }}" class="font-mono-tech text-[11px] uppercase text-white/60 hover:text-crimson">← All Articles</a>
        <div class="mt-6 font-mono-tech text-[10px] uppercase text-crimson font-semibold">{{ $blog->category }} · {{ $blog->published_at?->format('F d, Y') }}</div>
        <h1 class="mt-3 font-display text-3xl sm:text-5xl font-bold leading-[1.06]">{{ $blog->title }}</h1>
    </div>
</section>

<article class="bg-paper text-ink py-14 sm:py-20">
    <div class="mx-auto max-w-4xl px-5 sm:px-8">
        @if($blog->cover_image)
            <img src="{{ asset($blog->cover_image) }}" alt="{{ $blog->title }}" class="w-full aspect-[16/9] object-cover mb-10 bg-stone">
        @endif
        <div class="text-base sm:text-lg leading-relaxed text-ink/85 whitespace-pre-line">{{ $blog->content }}</div>

        <div class="mt-14 pt-8 border-t border-ink/15 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('contact') }}" class="rounded-full bg-crimson text-white px-6 py-3 font-mono-tech text-[11px] uppercase font-semibold hover:bg-ink transition">Discuss With Our Architects ↗</a>
            <a href="https://www.instagram.com/daxtonitss" target="_blank" rel="noopener" class="font-mono-tech text-[11px] uppercase hover:text-crimson">Follow @daxtonitss ↗</a>
        </div>
    </div>
</article>
@endsection
