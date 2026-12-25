@extends('layouts.app')

@section('title', 'Contact Desk — Daxton ITSS')

@section('content')
<section class="bg-ink text-paper pt-28 sm:pt-36 pb-14 sm:pb-20 border-b border-white/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">[ Contact ] · Enterprise Desk</span>
        <h1 class="font-display text-4xl sm:text-7xl font-bold leading-[0.95] max-w-4xl">
            Let’s engineer your next <span class="font-serif-accent text-crimson font-normal">breakthrough.</span>
        </h1>
    </div>
</section>

<section class="bg-paper text-ink py-14 sm:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-12">
        {{-- Inquiry Form --}}
        <div class="lg:col-span-7">
            <form action="{{ route('contact.submit') }}" method="POST" class="border border-ink/15 bg-white p-8 sm:p-10 space-y-5">
                @csrf
                <input type="hidden" name="source_page" value="{{ $utmSource ? 'utm-' . $utmSource : 'contact' }}">
                <input type="hidden" name="utm_source" value="{{ $utmSource ?? '' }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1.5">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-ink/25 bg-paper px-4 py-3 text-sm focus:border-crimson focus:outline-none" placeholder="Your name">
                        @error('name')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1.5">Work Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-ink/25 bg-paper px-4 py-3 text-sm focus:border-crimson focus:outline-none" placeholder="name@company.com">
                        @error('email')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1.5">Phone / WhatsApp</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full border border-ink/25 bg-paper px-4 py-3 text-sm focus:border-crimson focus:outline-none" placeholder="+91 98765 43210">
                    </div>
                    <div>
                        <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1.5">Company / Organization</label>
                        <input type="text" name="company" value="{{ old('company') }}" class="w-full border border-ink/25 bg-paper px-4 py-3 text-sm focus:border-crimson focus:outline-none" placeholder="Company name">
                    </div>
                </div>
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1.5">Area of Interest</label>
                    <select name="service_interest" class="w-full border border-ink/25 bg-paper px-4 py-3 text-sm focus:border-crimson focus:outline-none">
                        @foreach($services as $s)
                            <option value="{{ $s['title'] }}">{{ $s['title'] }}</option>
                        @endforeach
                        @foreach($products as $p)
                            <option value="{{ $p['name'] }} (SaaS)">{{ $p['name'] }} (SaaS Platform)</option>
                        @endforeach
                        <option value="Website Development & Design">Website Development &amp; Design</option>
                        <option value="Digital Marketing & SEO">Digital Marketing &amp; SEO</option>
                        <option value="Custom Software Development">Custom Software Development</option>
                    </select>
                </div>
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1.5">Project Requirements *</label>
                    <textarea name="message" rows="5" required class="w-full border border-ink/25 bg-paper px-4 py-3 text-sm focus:border-crimson focus:outline-none" placeholder="Tell us about your goals, seat count, cloud platform, or timeline...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="w-full sm:w-auto bg-crimson text-white px-9 py-4 font-mono-tech text-xs font-semibold uppercase tracking-wider hover:bg-ink transition cursor-pointer">
                    Submit Enterprise Inquiry ↗
                </button>
            </form>
        </div>

        {{-- Direct Channels & Offices --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-ink text-paper p-8">
                <span class="font-mono-tech text-[10px] uppercase text-crimson block mb-4">Direct Channels</span>
                <div class="space-y-4">
                    <div>
                        <span class="font-mono-tech text-[10px] uppercase text-white/45 block">Email</span>
                        <a href="mailto:{{ $company['email'] }}" class="font-display text-xl font-bold hover:text-crimson transition">{{ $company['email'] }}</a>
                    </div>
                    <div>
                        <span class="font-mono-tech text-[10px] uppercase text-white/45 block">Phone</span>
                        <a href="tel:{{ $company['phone'] }}" class="font-display text-xl font-bold hover:text-crimson transition">{{ $company['phone'] }}</a>
                    </div>
                    <div class="pt-4 border-t border-white/15">
                        <span class="font-mono-tech text-[10px] uppercase text-white/45 block mb-2.5">Social Presence</span>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($company['socials'] as $soc)
                                <a href="{{ $soc['url'] }}" target="_blank" rel="noopener" class="border border-white/20 px-3 py-2 text-xs font-mono-tech hover:bg-crimson hover:border-crimson transition flex items-center justify-between">
                                    <span>{{ $soc['name'] }}</span><span>↗</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            @foreach($company['offices'] as $office)
                <div class="border border-ink/15 bg-white p-7">
                    <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">{{ $office['label'] }}</span>
                    <p class="text-sm leading-relaxed text-ink/85">{{ $office['address'] }}</p>
                    <p class="mt-2 font-mono-tech text-[10px] text-muted">{{ $office['coords'] }} · {{ $office['hours'] }}</p>
                </div>
            @endforeach

            <div class="border border-ink/15 bg-stone p-6 font-mono-tech text-[11px] space-y-1">
                <div><strong>CIN:</strong> {{ $company['cin'] }}</div>
                <div><strong>GSTIN:</strong> {{ $company['gst'] }}</div>
            </div>
        </div>
    </div>
</section>
@endsection
