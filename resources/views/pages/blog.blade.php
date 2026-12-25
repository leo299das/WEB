@extends('layouts.app')

@section('title', 'Blog & Engineering Dispatches — Daxton ITSS')

@section('content')
<section class="bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 border-b border-white/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">[ Dispatches ] · Blog</span>
        <h1 class="font-display text-4xl sm:text-7xl font-bold leading-[0.95] max-w-4xl">
            Notes on AI, Cloud &amp; <span class="font-serif-accent text-crimson font-normal">operations.</span>
        </h1>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-24">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($blogs as $post)
            <a href="{{ route('blog.show', $post->slug) }}" class="group border border-ink/15 bg-white overflow-hidden flex flex-col">
                @if($post->cover_image)
                    <div class="aspect-[16/10] bg-stone overflow-hidden">
                        <img src="{{ asset($post->cover_image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                    </div>
                @endif
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">{{ $post->category }}</span>
                        <h2 class="mt-2 font-display text-2xl font-bold leading-snug group-hover:text-crimson transition">{{ $post->title }}</h2>
                        <p class="mt-2 text-xs sm:text-sm text-muted leading-relaxed">{{ $post->excerpt ?: Str::limit($post->content, 120) }}</p>
                    </div>
                    <div class="mt-5 font-mono-tech text-[10px] uppercase text-ink/55">{{ $post->published_at?->format('M d, Y') }} · Read →</div>
                </div>
            </a>
        @empty
            <p class="text-muted">No articles published yet.</p>
        @endforelse
    </div>
</section>
@endsection
