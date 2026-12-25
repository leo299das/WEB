@extends('layouts.app')

@section('title', 'Daxton ITSS — Enterprise AI, Workforce Intelligence & Cloud Resilience')

@section('content')

{{-- ===================================================================== --}}
{{-- 01 / MONUMENTAL FULL-BLEED HERO                                       --}}
{{-- ===================================================================== --}}
<section id="hero" data-chapter="01 / ENTERPRISE" class="relative min-h-[100svh] w-full bg-ink text-paper overflow-hidden flex flex-col justify-between pt-[64px] sm:pt-[74px]">
    {{-- Parallax Architectural Backdrop --}}
    <div class="hero-parallax-wrap absolute inset-0 z-0 pointer-events-none">
        <img src="{{ asset('images/hero-campus.jpg') }}" alt="Daxton ITSS Enterprise Headquarters" class="hero-bg-img h-full w-full object-cover object-center opacity-70">
        <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/55 to-ink/60"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-ink/85 via-ink/30 to-transparent"></div>
    </div>

    {{-- Top Meta Strip --}}
    <div class="relative z-10 mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-12 pt-10 sm:pt-14">
        <div class="hero-fade flex flex-wrap items-center justify-between gap-4 border-b border-white/15 pb-4 font-mono-tech text-[10px] sm:text-[11px] uppercase text-white/70">
            <div class="flex items-center gap-3">
                <span class="live-dot"></span>
                <span>{{ $company['legal_name'] }} · Est. {{ $company['since'] }}</span>
            </div>
            <div class="hidden sm:flex items-center gap-6">
                <span>CIN {{ $company['cin'] }}</span>
                <span>Pune · Satara · Global</span>
            </div>
        </div>
    </div>

    {{-- Center Editorial Headline --}}
    <div class="relative z-10 mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-12 py-12 sm:py-16">
        <h1 class="font-display font-bold text-white leading-[0.94] tracking-[-0.045em] text-[clamp(2.55rem,10.5vw,7.8rem)] max-w-[14ch]">
            <span class="line-mask"><span class="hero-line-inner">Systems built</span></span>
            <span class="line-mask"><span class="hero-line-inner">for <span class="font-serif-accent text-crimson font-normal tracking-normal pr-1 sm:pr-2">relentless</span></span></span>
            <span class="line-mask"><span class="hero-line-inner">scale<span class="text-crimson">.</span></span></span>
        </h1>

        <div class="mt-8 sm:mt-10 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-end">
            <p class="hero-fade lg:col-span-5 text-sm sm:text-base text-white/75 leading-relaxed max-w-xl">
                Enterprise AI, CX &amp; CCaaS, Zero-Trust Cybersecurity, and four proprietary SaaS platforms—<strong class="text-white font-semibold">ManPlanDx, DaxaTrail, DsynQ 360 &amp; QualDX</strong> powered by Appi AI.
            </p>
            <div class="hero-fade lg:col-span-7 flex flex-col sm:flex-row sm:flex-wrap lg:justify-end gap-3">
                <a href="#suite-pin-section" data-magnetic class="w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-crimson px-7 py-4 font-mono-tech text-[11px] font-semibold uppercase tracking-wider text-white hover:bg-white hover:text-ink transition-colors duration-300">
                    <span>Explore SaaS Suite</span>
                    <span>↓</span>
                </a>
                <a href="#roi-studio" data-magnetic class="w-full sm:w-auto inline-flex items-center justify-center gap-3 border border-white/30 bg-white/5 backdrop-blur-sm px-7 py-4 font-mono-tech text-[11px] font-semibold uppercase tracking-wider text-white hover:bg-white hover:text-ink transition-colors duration-300">
                    <span>Calculate AI ROI</span>
                    <span>↗</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Bottom Telemetry Bar (Instagram visible on mobile too!) --}}
    <div class="relative z-10 border-t border-white/15 bg-ink/60 backdrop-blur-md">
        <div class="mx-auto max-w-[1440px] px-4 sm:px-8 lg:px-12 py-3.5 sm:py-4 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 text-[10px] sm:text-[11px] font-mono-tech">
            <div class="flex items-center justify-between lg:justify-start lg:gap-4 border-r border-white/10 pr-3 sm:pr-4">
                <span class="text-white/40 uppercase">Cloud</span>
                <span class="text-white">AWS · GCP · Azure</span>
            </div>
            <div class="flex items-center justify-between lg:justify-start lg:gap-4 lg:border-r lg:border-white/10 lg:pr-4">
                <span class="text-white/40 uppercase">Instagram</span>
                <a href="https://www.instagram.com/daxtonitss" target="_blank" rel="noopener" class="text-crimson hover:text-white transition">@daxtonitss ↗</a>
            </div>
            <div class="hidden lg:flex items-center gap-4 border-r border-white/10 pr-4">
                <span class="text-white/40 uppercase">Partner</span>
                <a href="{{ $company['channel_partner']['url'] }}" target="_blank" rel="noopener" class="text-white hover:text-crimson transition">Sumwave.ai ↗</a>
            </div>
            <div class="hidden lg:flex items-center justify-end gap-2 text-white/55">
                <span>Scroll to explore</span>
                <span class="inline-block animate-bounce text-crimson">↓</span>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- VELOCITY-REACTIVE MARQUEE RIBBON                                      --}}
{{-- ===================================================================== --}}
<div class="bg-crimson text-white py-4 overflow-hidden border-y border-ink/10 select-none">
    <div class="marquee-viewport">
        <div class="marquee-track items-center gap-10" data-marquee data-speed="26">
            @for($i = 0; $i < 2; $i++)
                <div class="flex items-center gap-10 pr-10 font-display text-lg sm:text-xl font-bold uppercase tracking-tight">
                    <span>Enterprise AI</span><span class="text-ink/50">✦</span>
                    <span>ManPlanDx</span><span class="text-ink/50">✦</span>
                    <span>DaxaTrail</span><span class="text-ink/50">✦</span>
                    <span>DsynQ 360</span><span class="text-ink/50">✦</span>
                    <span>QualDX + Appi AI</span><span class="text-ink/50">✦</span>
                    <span>CX &amp; CCaaS</span><span class="text-ink/50">✦</span>
                    <span>Zero-Trust Security</span><span class="text-ink/50">✦</span>
                    <span>SD-WAN &amp; SASE</span><span class="text-ink/50">✦</span>
                </div>
            @endfor
        </div>
    </div>
</div>

{{-- ===================================================================== --}}
{{-- 02 / MANIFESTO, STUDIO PHOTO & ANIMATED METRICS                       --}}
{{-- ===================================================================== --}}
<section data-chapter="02 / MANIFESTO" class="bg-paper text-ink editorial-grid-light py-24 sm:py-32">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        {{-- Manifesto Top Row with Pure Transparent Red+Black Logo Mark --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            <div class="lg:col-span-5" data-reveal>
                <div class="flex items-center gap-3 mb-5">
                    <img src="{{ asset('images/logo01.png') }}" alt="Daxton ITSS" class="h-7 w-7 object-contain">
                    <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold">[ 02 ] · About Daxton ITSS</span>
                </div>
                <h2 class="font-display text-4xl sm:text-5xl font-bold leading-[1.02] tracking-tight">
                    Not another template agency. <span class="font-serif-accent font-normal text-ink/70">Real engineering IP.</span>
                </h2>
                <p class="mt-6 text-sm sm:text-base text-muted leading-relaxed">
                    Founded in 2021 in Maharashtra, <strong class="text-ink">Daxton IT Services &amp; Solutions Pvt. Ltd.</strong> partners with MNCs, global BPOs, and ambitious SMBs to replace fragile manual workflows with governable AI, Zero-Trust cloud infrastructure, and proprietary Workforce Intelligence software.
                </p>
                <div class="mt-8 flex flex-wrap gap-6 items-center">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 font-mono-tech text-[11px] uppercase font-semibold text-ink border-b-2 border-crimson pb-1 hover:text-crimson transition">
                        <span>Our Story &amp; Offices</span>
                        <span>→</span>
                    </a>
                    <span class="font-mono-tech text-[10px] uppercase text-muted">Pune HQ · Satara Hub</span>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="img-reveal aspect-[16/10] w-full bg-stone" data-cursor="STUDIO">
                    <img src="{{ asset('images/team-studio.jpg') }}" alt="Daxton ITSS engineering team collaborating in studio" class="h-full w-full object-cover">
                </div>
                <div class="mt-3 flex items-center justify-between font-mono-tech text-[10px] uppercase text-muted">
                    <span>Fig 01 — Architecture review, Maharashtra engineering studio</span>
                    <span>ISO-aligned delivery</span>
                </div>
            </div>
        </div>

        {{-- Animated Counter Band --}}
        <div class="mt-14 sm:mt-20 pt-10 sm:pt-14 border-t border-ink/15 grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-12" data-stagger>
            @foreach($company['stats'] as $stat)
                <div data-stagger-item class="border-l border-ink/15 pl-4 sm:pl-6">
                    <div class="font-mono-tech text-[9px] sm:text-[10px] uppercase text-crimson mb-2 sm:mb-3">{{ $stat['mono'] }}</div>
                    <div class="font-display text-4xl sm:text-6xl font-bold tracking-tight text-ink tabular-nums"
                         data-count-to="{{ $stat['value'] }}"
                         data-decimals="{{ $stat['decimals'] ?? 0 }}"
                         data-suffix="{{ $stat['suffix'] }}">
                        0{{ $stat['suffix'] }}
                    </div>
                    <p class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-muted font-medium leading-snug">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 03 / INTERACTIVE STICKY SPLIT-SCREEN — ENTERPRISE SERVICES            --}}
{{-- ===================================================================== --}}
<section id="capabilities" data-chapter="03 / CAPABILITIES" class="bg-ink text-paper editorial-grid-dark py-24 sm:py-32">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-12 border-b border-white/15" data-reveal>
            <div>
                <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">[ 03 ] · Enterprise Practices</span>
                <h2 class="font-display text-4xl sm:text-6xl font-bold leading-[0.98] tracking-tight">
                    Six core disciplines.<br>One <span class="font-serif-accent text-crimson font-normal">accountable</span> stack.
                </h2>
            </div>
            <p class="text-sm text-white/60 max-w-sm">
                Hover or focus any practice below to preview live architecture context, outcomes, and technology stack.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            {{-- Interactive Rows --}}
            <div class="lg:col-span-6 divide-y divide-white/12 border-b border-white/12">
                @foreach($services as $idx => $s)
                    <a href="{{ route('services.show', $s['slug']) }}"
                       data-service-row
                       data-index="{{ $s['index'] }}"
                       data-title="{{ $s['title'] }}"
                       data-tagline="{{ $s['tagline'] }}"
                       data-image="{{ asset($s['image']) }}"
                       data-url="{{ route('services.show', $s['slug']) }}"
                       data-stack='@json($s['stack'])'
                       data-cursor="VIEW"
                       class="group block py-6 sm:py-7 transition-colors hover:bg-white/[0.03] px-2 -mx-2 {{ $idx === 0 ? 'is-active' : '' }}">
                        <div class="lg:hidden mb-4 aspect-[16/9] w-full overflow-hidden bg-black border border-white/10">
                            <img src="{{ asset($s['image']) }}" alt="{{ $s['title'] }}" class="h-full w-full object-cover">
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-baseline gap-4 sm:gap-5">
                                <span class="font-mono-tech text-xs text-crimson">{{ $s['index'] }}</span>
                                <div>
                                    <h3 class="font-display text-2xl sm:text-3xl font-bold text-white group-hover:text-crimson transition-colors duration-300">
                                        {{ $s['title'] }}
                                    </h3>
                                    <p class="mt-1.5 text-xs sm:text-sm text-white/55 max-w-md leading-relaxed">{{ $s['tagline'] }}</p>
                                    <div class="lg:hidden mt-3 flex flex-wrap gap-1.5">
                                        @foreach(array_slice($s['stack'], 0, 3) as $tech)
                                            <span class="border border-white/15 px-2 py-0.5 text-[9px] font-mono-tech uppercase text-white/70">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <span class="font-mono-tech text-lg text-white/35 group-hover:text-crimson group-hover:translate-x-1 transition-all shrink-0">→</span>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Sticky Visual Preview Frame --}}
            <div class="hidden lg:block lg:col-span-6 lg:sticky lg:top-24">
                <div class="border border-white/15 bg-graphite overflow-hidden">
                    <div class="relative aspect-[16/10] overflow-hidden bg-black">
                        <img id="service-preview-img" src="{{ asset($services[0]['image']) }}" alt="{{ $services[0]['title'] }}" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-graphite via-transparent to-transparent"></div>
                        <span id="service-preview-index" class="absolute top-5 left-5 font-mono-tech text-xs bg-crimson text-white px-2.5 py-1">{{ $services[0]['index'] }}</span>
                    </div>
                    <div class="p-7">
                        <h4 id="service-preview-title" class="font-display text-2xl font-bold text-white">{{ $services[0]['title'] }}</h4>
                        <p id="service-preview-tagline" class="mt-2 text-sm text-white/65 leading-relaxed">{{ $services[0]['tagline'] }}</p>
                        <div id="service-preview-stack" class="mt-5 flex flex-wrap gap-2">
                            @foreach(array_slice($services[0]['stack'], 0, 4) as $tech)
                                <span class="border border-white/15 px-2.5 py-1 text-[10px] font-mono-tech uppercase text-white/75">{{ $tech }}</span>
                            @endforeach
                        </div>
                        <a id="service-preview-link" href="{{ route('services.show', $services[0]['slug']) }}" class="mt-6 inline-flex items-center gap-2 font-mono-tech text-[11px] uppercase font-semibold text-crimson hover:text-white transition">
                            <span>Explore Practice Blueprint</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 04 / PINNED HORIZONTAL SCROLL — WORKFORCE INTELLIGENCE SUITE          --}}
{{-- ===================================================================== --}}
<section id="suite-pin-section" data-chapter="04 / PLATFORMS" class="bg-charcoal text-paper lg:h-screen flex flex-col justify-between overflow-hidden py-20 lg:py-0">
    {{-- Header Bar --}}
    <div class="mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-12 lg:pt-24 pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4 shrink-0">
        <div>
            <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-2">[ 04 ] · Proprietary SaaS IP</span>
            <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-tight">
                Workforce Intelligence <span class="font-serif-accent text-crimson font-normal">Suite.</span>
            </h2>
        </div>
        <div class="flex items-center gap-4">
            <span class="font-mono-tech text-[10px] uppercase text-crimson lg:text-white/50">Swipe horizontally →</span>
            <div class="hidden lg:block w-36 h-[2px] bg-white/15 overflow-hidden">
                <div id="suite-progress-fill" class="h-full w-full bg-crimson origin-left scale-x-0"></div>
            </div>
            <a href="{{ route('products.index') }}" class="font-mono-tech text-[11px] uppercase text-white hover:text-crimson transition">All 4 ↗</a>
        </div>
    </div>

    {{-- Horizontal Sliding Track (Touch swipe on mobile, GSAP pin on desktop) --}}
    <div class="lg:flex-1 flex items-center overflow-visible">
        <div id="suite-horizontal-track" class="suite-track px-4 sm:px-8 lg:px-12 gap-4 sm:gap-6 lg:gap-8 pb-4 lg:pb-0">
            @foreach($products as $p)
                <article class="suite-panel bg-ink border border-white/15 grid grid-cols-1 lg:grid-cols-12 overflow-hidden group" data-cursor="EXPLORE">
                    <div class="lg:col-span-6 relative min-h-[260px] lg:min-h-[430px] overflow-hidden bg-black">
                        <img src="{{ asset($p['image']) }}" alt="{{ $p['name'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105 opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-transparent to-transparent"></div>
                        <div class="absolute top-5 left-5 flex items-center gap-2">
                            <span class="bg-crimson text-white font-mono-tech text-[10px] uppercase px-2.5 py-1">{{ $p['index'] }}</span>
                            <span class="bg-ink/80 backdrop-blur-sm border border-white/20 text-white font-mono-tech text-[10px] uppercase px-2.5 py-1">{{ $p['status'] }}</span>
                        </div>
                    </div>

                    <div class="lg:col-span-6 p-7 sm:p-10 flex flex-col justify-between">
                        <div>
                            <div class="font-mono-tech text-[10px] uppercase text-white/45">{{ $p['badge'] }}</div>
                            <h3 class="mt-2 font-display text-3xl sm:text-5xl font-bold text-white tracking-tight">{{ $p['name'] }}</h3>
                            <p class="mt-4 text-sm text-white/70 leading-relaxed">{{ $p['summary'] }}</p>

                            <div class="mt-7 grid grid-cols-3 gap-3 border-y border-white/12 py-4">
                                @foreach($p['metrics'] as $m)
                                    <div>
                                        <div class="font-display text-lg font-bold text-white">{{ $m['k'] }}</div>
                                        <div class="font-mono-tech text-[9px] uppercase text-white/45 mt-0.5 leading-snug">{{ $m['v'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-7 flex items-center justify-between">
                            <a href="{{ route('products.show', $p['slug']) }}" class="inline-flex items-center gap-2 bg-white text-ink px-5 py-3 font-mono-tech text-[10px] font-semibold uppercase tracking-wider hover:bg-crimson hover:text-white transition">
                                <span>Inspect {{ $p['name'] }}</span>
                                <span>↗</span>
                            </a>
                            <span class="font-mono-tech text-[10px] uppercase text-white/35">{{ $p['suite'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    <div class="hidden lg:block h-10 shrink-0"></div>
</section>

{{-- ===================================================================== --}}
{{-- 05 / INTERACTIVE BPO & AI ROI ESTIMATOR                               --}}
{{-- ===================================================================== --}}
<section id="roi-studio" data-chapter="05 / ROI STUDIO" class="bg-ink text-paper py-24 sm:py-32 border-t border-white/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5" data-reveal>
                <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-4">[ 05 ] · Interactive Estimator</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold leading-[1.02]">
                    Model your <span class="font-serif-accent text-crimson font-normal">annual savings</span> in real time.
                </h2>
                <p class="mt-5 text-sm text-white/65 leading-relaxed">
                    Adjust your contact center or back-office parameters to estimate combined annual efficiency gains from ManPlanDx capacity optimization, DaxaTrail idle-time recovery, and QualDX / Appi AI automation.
                </p>

                <div class="mt-8 flex items-center gap-3">
                    <span class="font-mono-tech text-[10px] uppercase text-white/50">Display Currency:</span>
                    <select id="roi-currency" class="bg-graphite border border-white/25 text-white font-mono-tech text-xs px-3 py-1.5 focus:border-crimson focus:outline-none">
                        <option value="INR">INR (₹ Lakhs / Cr)</option>
                        <option value="USD">USD ($K / M)</option>
                    </select>
                </div>

                {{-- Sliders --}}
                <div class="mt-9 space-y-7">
                    <div>
                        <div class="flex items-center justify-between mb-3 font-mono-tech text-xs">
                            <label for="roi-seats" class="uppercase text-white/70">Active Seats / Agents</label>
                            <span id="roi-seats-val" class="text-white font-semibold tabular-nums">500</span>
                        </div>
                        <input id="roi-seats" type="range" min="50" max="5000" step="50" value="500" class="dx-slider">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3 font-mono-tech text-xs">
                            <label for="roi-cost" class="uppercase text-white/70">Blended Hourly Cost</label>
                            <span id="roi-cost-val" class="text-white font-semibold tabular-nums">$12/hr</span>
                        </div>
                        <input id="roi-cost" type="range" min="4" max="35" step="1" value="12" class="dx-slider">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3 font-mono-tech text-xs">
                            <label for="roi-aht" class="uppercase text-white/70">Target AI / QA Efficiency Lift</label>
                            <span id="roi-aht-val" class="text-white font-semibold tabular-nums">18%</span>
                        </div>
                        <input id="roi-aht" type="range" min="5" max="40" step="1" value="18" class="dx-slider">
                    </div>
                </div>
            </div>

            {{-- Live Readout Panel --}}
            <div class="lg:col-span-7" data-reveal data-delay="0.1">
                <div class="bg-graphite border border-white/15 p-6 sm:p-12">
                    <div class="flex items-center justify-between pb-5 sm:pb-6 border-b border-white/12">
                        <span class="font-mono-tech text-[10px] uppercase text-white/50">Projected Annual Impact</span>
                        <span class="inline-flex items-center gap-2 font-mono-tech text-[10px] uppercase text-crimson">
                            <span class="live-dot"></span> Live Model
                        </span>
                    </div>

                    <div class="py-6 sm:py-8 border-b border-white/12">
                        <div id="roi-total" class="font-display text-5xl sm:text-7xl font-bold text-white tracking-tight tabular-nums">₹2.06 Cr</div>
                        <div class="mt-2 font-mono-tech text-xs uppercase text-white/55">
                            Estimated ROI Payback Period: <span id="roi-payback" class="text-crimson font-semibold">3.4 months</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-8">
                        <div class="border-l-2 border-crimson pl-4">
                            <div class="font-mono-tech text-[10px] uppercase text-white/45">ManPlanDx</div>
                            <div id="roi-manplan" class="mt-1 font-display text-2xl font-bold text-white tabular-nums">—</div>
                            <div class="text-[11px] text-white/50 mt-0.5">Seat &amp; shrinkage lift</div>
                        </div>
                        <div class="border-l-2 border-white/30 pl-4">
                            <div class="font-mono-tech text-[10px] uppercase text-white/45">DaxaTrail</div>
                            <div id="roi-daxatrail" class="mt-1 font-display text-2xl font-bold text-white tabular-nums">—</div>
                            <div class="text-[11px] text-white/50 mt-0.5">Idle &amp; AUX recovery</div>
                        </div>
                        <div class="border-l-2 border-white/30 pl-4">
                            <div class="font-mono-tech text-[10px] uppercase text-white/45">QualDX + AI</div>
                            <div id="roi-qualdx" class="mt-1 font-display text-2xl font-bold text-white tabular-nums">—</div>
                            <div class="text-[11px] text-white/50 mt-0.5">Automated QA &amp; AHT</div>
                        </div>
                    </div>

                    <div class="mt-9 pt-6 border-t border-white/12 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <p class="text-[11px] text-white/45 max-w-sm">Directional enterprise benchmark model. Book a custom architecture audit for exact multi-site figures.</p>
                        <a href="{{ route('contact') }}" data-magnetic class="shrink-0 bg-crimson px-6 py-3.5 font-mono-tech text-[11px] font-semibold uppercase tracking-wider text-white hover:bg-white hover:text-ink transition text-center">
                            Request Custom Audit ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 06 / CASE STUDIES & MEASURABLE IMPACT                                 --}}
{{-- ===================================================================== --}}
<section data-chapter="06 / IMPACT" class="bg-paper text-ink editorial-grid-light py-24 sm:py-32">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-12 border-b border-ink/15" data-reveal>
            <div>
                <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-3">[ 06 ] · Proven Outcomes</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold tracking-tight">Field-tested <span class="font-serif-accent font-normal text-ink/70">results.</span></h2>
            </div>
            <a href="{{ route('case-studies') }}" class="font-mono-tech text-[11px] uppercase font-semibold border-b-2 border-ink pb-1 hover:text-crimson hover:border-crimson transition">All Case Studies →</a>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-10" data-stagger>
            @foreach($caseStudies as $cs)
                <a href="{{ route('products.show', $cs['slug']) }}" data-stagger-item data-cursor="READ" class="group block border-b border-ink/15 pb-8">
                    <div class="img-reveal aspect-[16/10] bg-stone overflow-hidden">
                        <img src="{{ asset($cs['image']) }}" alt="{{ $cs['product'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                    </div>
                    <div class="mt-5 flex items-baseline justify-between gap-4">
                        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">{{ $cs['product'] }} · {{ $cs['client_type'] }}</span>
                        <span class="font-display text-xl font-bold text-ink">{{ $cs['metric'] }}</span>
                    </div>
                    <h3 class="mt-2 font-display text-2xl font-bold leading-snug group-hover:text-crimson transition-colors">{{ $cs['headline'] }}</h3>
                    <p class="mt-2 text-sm text-muted leading-relaxed">{{ $cs['summary'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 07 / INSTAGRAM HUB (@daxtonitss) & VISUAL JOURNAL                     --}}
{{-- ===================================================================== --}}
<section id="instagram" data-chapter="07 / INSTAGRAM" class="bg-stone text-ink py-24 sm:py-32 border-y border-ink/10">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end pb-10 border-b border-ink/15" data-reveal>
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 font-mono-tech text-[11px] uppercase text-crimson font-semibold mb-4">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    <span>[ 07 ] · Visual Journal · Instagram</span>
                </span>
                <h2 class="font-display text-4xl sm:text-6xl font-bold leading-[0.98] tracking-tight">
                    Inside Daxton<br><span class="font-serif-accent text-crimson font-normal">@daxtonitss</span>
                </h2>
            </div>

            <div class="lg:col-span-5 flex flex-wrap lg:justify-end gap-3">
                <button type="button" data-copy-handle class="border border-ink/25 bg-paper px-5 py-3 font-mono-tech text-[11px] font-semibold uppercase hover:border-ink transition cursor-pointer">
                    Copy Handle
                </button>
                <a href="https://www.instagram.com/daxtonitss" target="_blank" rel="noopener" data-magnetic class="inline-flex items-center gap-2 bg-ink text-paper px-6 py-3 font-mono-tech text-[11px] font-semibold uppercase tracking-wider hover:bg-crimson transition">
                    <span>Follow @daxtonitss</span>
                    <span>↗</span>
                </a>
            </div>
        </div>

        {{-- Interactive Filter Pills (Horizontal swipe on mobile) --}}
        <div class="mt-7 sm:mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
            <div class="flex flex-nowrap overflow-x-auto no-scrollbar gap-2 pb-1">
                @foreach(['All', 'AI Lab', 'Inside Daxton', 'Products', 'Culture'] as $cat)
                    <button type="button" data-ig-filter="{{ $cat }}"
                            class="shrink-0 px-4 py-2 font-mono-tech text-[10px] uppercase border transition cursor-pointer {{ $cat === 'All' ? 'bg-ink text-paper border-ink' : 'border-ink/20 text-ink/70 hover:border-ink' }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
            <span class="font-mono-tech text-[10px] uppercase text-muted">Tap any frame to preview</span>
        </div>

        {{-- Editorial Photo Grid (2-column Instagram feel on mobile!) --}}
        <div class="mt-7 sm:mt-10 grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5" data-stagger>
            @foreach($gallery as $post)
                <button type="button"
                        data-stagger-item
                        data-ig-item
                        data-category="{{ $post['category'] }}"
                        data-lightbox-src="{{ asset($post['image']) }}"
                        data-lightbox-caption="{{ $post['caption'] }}"
                        data-lightbox-tag="{{ $post['category'] }} · {{ $post['date'] }}"
                        data-cursor="OPEN"
                        class="group relative aspect-[4/5] w-full overflow-hidden bg-ink text-left cursor-pointer">
                    <img src="{{ asset($post['image']) }}" alt="{{ $post['caption'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/20 to-transparent opacity-75 group-hover:opacity-95 transition-opacity"></div>
                    <div class="absolute top-2.5 left-2.5 right-2.5 sm:top-4 sm:left-4 sm:right-4 flex items-center justify-between font-mono-tech text-[8px] sm:text-[9px] uppercase text-white/85">
                        <span class="bg-crimson px-1.5 sm:px-2 py-0.5 text-white">{{ $post['tag'] }}</span>
                        <span>♥ {{ $post['likes'] }}</span>
                    </div>
                    <div class="absolute bottom-3 left-3 right-3 sm:bottom-5 sm:left-5 sm:right-5 text-white">
                        <div class="font-mono-tech text-[8px] sm:text-[9px] uppercase text-white/60 mb-1">@daxtonitss · {{ $post['date'] }}</div>
                        <p class="text-[11px] sm:text-sm leading-snug line-clamp-2 font-medium">{{ $post['caption'] }}</p>
                    </div>
                </button>
            @endforeach
        </div>

        {{-- Full Social Ecosystem Bar --}}
        <div class="mt-10 sm:mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border border-ink/15 bg-paper divide-y sm:divide-y-0 sm:divide-x divide-ink/15">
            @foreach($company['socials'] as $soc)
                <a href="{{ $soc['url'] }}" target="_blank" rel="noopener" class="group p-6 hover:bg-ink hover:text-paper transition-colors duration-300">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-lg font-bold">{{ $soc['name'] }}</span>
                        <span class="text-crimson group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform">↗</span>
                    </div>
                    <div class="mt-1 font-mono-tech text-[10px] text-muted group-hover:text-white/60 truncate">{{ $soc['handle'] }}</div>
                    <p class="mt-3 text-xs text-muted group-hover:text-white/75 leading-snug">{{ $soc['desc'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 08 / CLOUD ECOSYSTEM, SUMWAVE & SMB GROWTH TRACK                      --}}
{{-- ===================================================================== --}}
<section data-chapter="08 / ECOSYSTEM" class="bg-paper text-ink py-24 sm:py-32">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        {{-- Cloud Partners --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-20 border-b border-ink/15">
            <div class="lg:col-span-4" data-reveal>
                <span class="font-mono-tech text-[11px] uppercase text-crimson font-semibold block mb-3">[ 08 ] · Ecosystem</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight">Engineered natively on hyperscale clouds.</h2>
                <div class="mt-6 border border-crimson/30 bg-crimson/[0.04] p-5">
                    <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">{{ $company['channel_partner']['label'] }}</span>
                    <div class="mt-1 font-display text-xl font-bold">{{ $company['channel_partner']['name'] }}</div>
                    <p class="mt-1.5 text-xs text-muted leading-relaxed">{{ $company['channel_partner']['description'] }}</p>
                    <a href="{{ $company['channel_partner']['url'] }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-1 font-mono-tech text-[10px] uppercase font-semibold text-crimson hover:underline">Visit Sumwave.ai ↗</a>
                </div>
            </div>

            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-5" data-stagger>
                @foreach($cloudPartners as $cp)
                    <div data-stagger-item class="border border-ink/15 p-7 flex flex-col justify-between bg-white hover:border-ink transition">
                        <div>
                            <span class="inline-block bg-ink text-paper font-mono-tech text-[11px] font-semibold uppercase px-3 py-1">{{ $cp['short'] }}</span>
                            <h3 class="mt-5 font-display text-xl font-bold">{{ $cp['name'] }}</h3>
                            <div class="mt-1 font-mono-tech text-[10px] text-crimson uppercase">{{ $cp['focus'] }}</div>
                            <p class="mt-3 text-xs text-muted leading-relaxed">{{ $cp['description'] }}</p>
                        </div>
                        <a href="{{ route('partners') }}" class="mt-6 font-mono-tech text-[10px] uppercase font-semibold text-ink hover:text-crimson transition">Learn More →</a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- SMB & Growth Services Strip --}}
        <div class="pt-20">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-reveal>
                <div>
                    <span class="font-mono-tech text-[11px] uppercase text-muted block mb-2">Growing Businesses · SMB Track</span>
                    <h3 class="font-display text-3xl font-bold">Full-stack digital services for fast-moving brands.</h3>
                </div>
                <a href="{{ route('smb.index') }}" class="font-mono-tech text-[11px] uppercase font-semibold text-crimson hover:underline">View All Growth Services →</a>
            </div>
            <div class="divide-y divide-ink/15 border-y border-ink/15">
                @foreach($smbServices as $idx => $smb)
                    <a href="{{ route('smb.index') }}#{{ $smb['slug'] }}" class="group py-5 grid grid-cols-1 md:grid-cols-12 gap-4 items-center hover:bg-white px-3 -mx-3 transition">
                        <span class="md:col-span-1 font-mono-tech text-xs text-crimson">0{{ $idx + 1 }}</span>
                        <span class="md:col-span-4 font-display text-xl font-bold group-hover:text-crimson transition">{{ $smb['title'] }}</span>
                        <span class="md:col-span-5 text-xs sm:text-sm text-muted">{{ $smb['desc'] }}</span>
                        <span class="md:col-span-2 md:text-right font-mono-tech text-[10px] uppercase text-ink/50 group-hover:text-crimson">{{ $smb['tag'] }} →</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================== --}}
{{-- 09 / HIGH-IMPACT CLOSING CTA CURTAIN                                  --}}
{{-- ===================================================================== --}}
<section class="relative bg-crimson text-white py-24 sm:py-32 overflow-hidden">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-end">
            <div class="lg:col-span-8" data-reveal>
                <span class="font-mono-tech text-[11px] uppercase text-white/80 block mb-5">[ 09 ] · Start the Conversation</span>
                <h2 class="font-display text-5xl sm:text-7xl font-bold leading-[0.94] tracking-tight">
                    Ready to replace<br><span class="font-serif-accent font-normal text-ink">ordinary</span> software?
                </h2>
            </div>
            <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3" data-reveal data-delay="0.1">
                <a href="{{ route('contact') }}" data-magnetic class="text-center bg-ink text-white px-8 py-5 font-mono-tech text-xs font-semibold uppercase tracking-wider hover:bg-white hover:text-ink transition-colors duration-300">
                    Book Enterprise Consultation ↗
                </a>
                <a href="tel:{{ $company['phone'] }}" class="text-center border border-white/50 text-white px-8 py-4 font-mono-tech text-xs uppercase tracking-wider hover:bg-white hover:text-ink transition-colors duration-300">
                    Call {{ $company['phone'] }}
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
