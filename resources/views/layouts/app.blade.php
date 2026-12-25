<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0a0a0b">

    <title>@yield('title', 'Daxton ITSS — Enterprise AI, Workforce Intelligence & Cloud Resilience')</title>
    <meta name="description" content="@yield('meta_description', 'Daxton IT Services & Solutions Pvt. Ltd. — Enterprise AI, CX & CCaaS, Cybersecurity, Network & Data Center, RPA, BI, and proprietary SaaS: ManPlanDx, DaxaTrail, DsynQ 360 & QualDX powered by Appi AI.')">

    <meta property="og:site_name" content="Daxton ITSS">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Daxton ITSS — Enterprise AI & Workforce Intelligence')">
    <meta property="og:description" content="@yield('meta_description', 'Enterprise technology partner for MNCs, BPOs, and growing businesses across India and globally.')">
    <meta property="og:image" content="{{ asset('images/hero-campus.jpg') }}">

    <link rel="icon" href="{{ asset('images/logo01.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink antialiased selection:bg-crimson selection:text-white">
    {{-- Film Grain Overlay --}}
    <div class="grain-overlay" aria-hidden="true"></div>

    {{-- Top Crimson Scroll Progress Rail --}}
    <div id="scroll-progress-bar" aria-hidden="true"></div>

    {{-- Custom Magnetic Cursor --}}
    <div id="dx-cursor" aria-hidden="true">
        <span id="dx-cursor-label"></span>
    </div>

    {{-- Opening Preloader (first visit per session, 0.85s) --}}
    <div id="dx-preloader" aria-hidden="true">
        <div class="flex items-center justify-between font-mono-tech text-[11px] uppercase text-white/60">
            <span>Daxton ITSS® — Est. 2021</span>
            <span>Pune · Satara</span>
        </div>
        <div class="flex items-end justify-between gap-6">
            <div>
                <div class="mb-4 flex items-center gap-3">
                    <img src="{{ asset('images/logo-dark.png') }}" alt="Daxton ITSS" class="h-10 w-10 sm:h-12 sm:w-12 object-contain">
                    <span class="font-mono-tech text-[10px] uppercase tracking-widest text-white/50">Initializing Studio</span>
                </div>
                <div class="font-display text-[13vw] sm:text-[12vw] leading-[0.85] font-bold tracking-tight text-white">
                    DAXTON<span class="text-crimson">.</span>
                </div>
            </div>
            <div class="font-mono-tech text-4xl sm:text-7xl font-medium tabular-nums text-white" id="dx-preloader-count">000</div>
        </div>
        <div class="h-[2px] w-full bg-white/15 overflow-hidden">
            <div id="dx-preloader-bar" class="h-full w-full origin-left scale-x-0 bg-crimson"></div>
        </div>
    </div>

    @php
        $navCompany = \App\Data\DaxtonCatalog::company();
        $navServices = \App\Data\DaxtonCatalog::services();
        $navProducts = \App\Data\DaxtonCatalog::products();
        $isLightHero = View::hasSection('light_header');
    @endphp

    {{-- Architectural Header --}}
    <header id="dx-navbar" class="fixed top-0 left-0 right-0 z-50 border-b border-white/10 text-white {{ $isLightHero ? 'bg-ink/95 backdrop-blur-md' : 'bg-transparent' }}">
        <div class="mx-auto flex h-[64px] sm:h-[74px] max-w-[1440px] items-center justify-between px-4 sm:px-8 lg:px-12">
            {{-- Brand Mark (100% transparent, zero white box) --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
                <img src="{{ asset('images/logo-dark.png') }}" alt="Daxton ITSS Logo" class="h-8 w-8 sm:h-9 sm:w-9 object-contain transition-transform duration-300 group-hover:scale-105">
                <div class="leading-none">
                    <span class="font-display text-[14px] sm:text-[15px] font-bold tracking-tight uppercase">Daxton ITSS</span>
                    <span id="nav-chapter" class="hidden sm:block mt-0.5 font-mono-tech text-[9px] uppercase text-white/55">01 / ENTERPRISE</span>
                </div>
            </a>

            {{-- Primary Navigation --}}
            <nav class="hidden lg:flex items-center gap-7 text-[12px] font-medium tracking-wide uppercase text-white/80">
                <div class="relative group py-6">
                    <button type="button" class="flex items-center gap-1.5 hover:text-white transition cursor-pointer">
                        <span>Capabilities</span>
                        <span class="text-crimson text-[10px]">+</span>
                    </button>
                    <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 top-full w-[540px] bg-ink border border-white/15 p-5 shadow-2xl">
                        <div class="mb-3 flex items-center justify-between font-mono-tech text-[10px] uppercase text-white/45 border-b border-white/10 pb-2">
                            <span>Enterprise Practices</span>
                            <span>01 — 06</span>
                        </div>
                        <div class="grid grid-cols-2 gap-1">
                            @foreach($navServices as $s)
                                <a href="{{ route('services.show', $s['slug']) }}" class="group/item flex items-start gap-3 p-2.5 hover:bg-white/5 transition">
                                    <span class="font-mono-tech text-[10px] text-crimson mt-0.5">{{ $s['index'] }}</span>
                                    <div>
                                        <div class="text-[13px] font-semibold text-white group-hover/item:text-crimson transition">{{ $s['title'] }}</div>
                                        <div class="text-[11px] normal-case text-white/50 leading-snug mt-0.5">{{ $s['eyebrow'] }}</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <div class="mt-3 pt-3 border-t border-white/10 flex items-center justify-between">
                            <a href="{{ route('smb.index') }}" class="text-[11px] font-mono-tech uppercase text-white/70 hover:text-crimson transition">SMB & Growth Services →</a>
                            <a href="{{ route('partners') }}" class="text-[11px] font-mono-tech uppercase text-white/70 hover:text-crimson transition">Cloud Partners →</a>
                        </div>
                    </div>
                </div>

                <div class="relative group py-6">
                    <a href="{{ route('products.index') }}" class="flex items-center gap-1.5 hover:text-white transition">
                        <span>Platforms</span>
                        <span class="text-crimson text-[10px]">+</span>
                    </a>
                    <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 top-full w-[340px] bg-ink border border-white/15 p-4 shadow-2xl">
                        <div class="mb-2 font-mono-tech text-[10px] uppercase text-white/45 border-b border-white/10 pb-2">Workforce Intelligence Suite</div>
                        @foreach($navProducts as $p)
                            <a href="{{ route('products.show', $p['slug']) }}" class="flex items-center justify-between py-2.5 px-2 hover:bg-white/5 transition group/p">
                                <div>
                                    <div class="text-[13px] font-semibold text-white group-hover/p:text-crimson transition">{{ $p['name'] }}</div>
                                    <div class="text-[10px] normal-case text-white/50">{{ $p['badge'] }}</div>
                                </div>
                                <span class="font-mono-tech text-[10px] text-white/40 group-hover/p:text-crimson">→</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('case-studies') }}" class="hover:text-white transition dx-underline">Impact</a>
                <a href="{{ route('about') }}" class="hover:text-white transition dx-underline">About</a>
                <a href="{{ route('careers') }}" class="hover:text-white transition dx-underline">Careers</a>
                <a href="{{ $navCompany['socials'][0]['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-white/80 hover:text-crimson transition">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    <span>@daxtonitss</span>
                </a>
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('contact') }}" data-magnetic class="hidden sm:inline-flex items-center gap-2.5 bg-crimson px-5 py-2.5 text-[11px] font-mono-tech font-semibold uppercase tracking-wider text-white hover:bg-white hover:text-ink transition-colors duration-300">
                    <span>Start Project</span>
                    <span class="text-xs leading-none">↗</span>
                </a>
                <button id="mobile-menu-open" type="button" aria-label="Open menu" class="lg:hidden inline-flex h-10 w-10 items-center justify-center border border-white/20 text-white hover:bg-white hover:text-ink transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- Mobile Full-Screen Drawer --}}
    <div id="mobile-menu-drawer" data-lenis-prevent class="hidden fixed inset-0 z-[100] bg-ink text-white flex flex-col justify-between p-5 sm:p-8 overflow-y-auto">
        <div class="flex items-center justify-between border-b border-white/15 pb-4 shrink-0">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-dark.png') }}" alt="Daxton ITSS" class="h-8 w-8 object-contain">
                <span class="font-display text-lg font-bold uppercase tracking-tight">Daxton ITSS<span class="text-crimson">.</span></span>
            </a>
            <button id="mobile-menu-close" type="button" aria-label="Close menu" class="h-11 w-11 border border-white/25 flex items-center justify-center text-white text-lg">✕</button>
        </div>
        <div class="my-6 space-y-2.5">
            <a href="{{ route('home') }}" class="block font-display text-3xl sm:text-4xl font-bold py-1.5 border-b border-white/8 hover:text-crimson transition">Home</a>
            <a href="{{ route('products.index') }}" class="block font-display text-3xl sm:text-4xl font-bold py-1.5 border-b border-white/8 hover:text-crimson transition">SaaS Platforms</a>
            <a href="{{ route('services.show', 'enterprise-ai') }}" class="block font-display text-3xl sm:text-4xl font-bold py-1.5 border-b border-white/8 hover:text-crimson transition">Enterprise AI</a>
            <a href="{{ route('smb.index') }}" class="block font-display text-3xl sm:text-4xl font-bold py-1.5 border-b border-white/8 hover:text-crimson transition">Growth &amp; SMB</a>
            <a href="{{ route('case-studies') }}" class="block font-display text-3xl sm:text-4xl font-bold py-1.5 border-b border-white/8 hover:text-crimson transition">Impact Studies</a>
            <a href="{{ route('about') }}" class="block font-display text-3xl sm:text-4xl font-bold py-1.5 border-b border-white/8 hover:text-crimson transition">About Us</a>
            <a href="{{ route('careers') }}" class="block font-display text-3xl sm:text-4xl font-bold py-1.5 border-b border-white/8 hover:text-crimson transition">Careers</a>
            <a href="{{ route('contact') }}" class="block font-display text-3xl sm:text-4xl font-bold py-2 text-crimson">Contact Desk ↗</a>
        </div>
        <div class="border-t border-white/15 pt-5 space-y-3 text-xs font-mono-tech text-white/70 shrink-0">
            <div class="flex flex-col gap-1.5">
                <a href="mailto:{{ $navCompany['email'] }}" class="text-white">{{ $navCompany['email'] }}</a>
                <a href="tel:{{ $navCompany['phone'] }}" class="text-crimson">{{ $navCompany['phone'] }}</a>
            </div>
            <div class="flex flex-wrap gap-3 pt-1">
                @foreach($navCompany['socials'] as $soc)
                    <a href="{{ $soc['url'] }}" target="_blank" rel="noopener" class="uppercase border border-white/20 px-3 py-1.5 text-[10px] text-white hover:bg-crimson hover:border-crimson transition">{{ $soc['name'] }} ↗</a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Flash Message Toast --}}
    @if(session('success'))
        <div id="dx-toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[120] max-w-md bg-ink text-white border-l-4 border-crimson px-5 py-4 shadow-2xl flex items-start gap-4">
            <div class="text-xs leading-relaxed">
                <span class="font-mono-tech text-[10px] uppercase text-crimson block mb-0.5">Confirmed</span>
                {{ session('success') }}
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-white/50 hover:text-white">✕</button>
        </div>
    @endif

    {{-- Main Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Monumental Architectural Footer --}}
    <footer class="bg-ink text-paper pt-20 pb-10 border-t border-white/10 overflow-hidden">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
            {{-- Top Dispatch & Contact Row --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 pb-16 border-b border-white/12">
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="live-dot"></span>
                        <span class="font-mono-tech text-[11px] uppercase text-white/65">Accepting Enterprise Builds · <span id="ist-clock">IST</span></span>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl font-semibold leading-tight text-white">
                        Engineering software &amp; AI systems built for <span class="font-serif-accent text-crimson text-4xl sm:text-5xl">permanence.</span>
                    </h2>
                    <p class="mt-4 text-sm text-white/60 max-w-md leading-relaxed">
                        {{ $navCompany['legal_name'] }} — Enterprise technology partner for MNCs, BPOs, and high-growth businesses since {{ $navCompany['since'] }}.
                    </p>

                    {{-- Dispatch Subscription --}}
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-7 flex max-w-md border border-white/20 focus-within:border-crimson transition">
                        @csrf
                        <input type="email" name="email" required placeholder="Work email for engineering dispatches" class="w-full bg-transparent px-4 py-3 text-xs text-white placeholder:text-white/40 focus:outline-none">
                        <button type="submit" class="shrink-0 bg-white text-ink px-5 py-3 font-mono-tech text-[10px] font-semibold uppercase tracking-wider hover:bg-crimson hover:text-white transition">Subscribe</button>
                    </form>
                    @if(session('newsletter_success'))
                        <p class="mt-2 text-xs font-mono-tech text-crimson">{{ session('newsletter_success') }}</p>
                    @endif
                </div>

                {{-- Columns --}}
                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-8 text-xs">
                    <div>
                        <h3 class="font-mono-tech text-[10px] uppercase text-white/40 mb-4">Enterprise</h3>
                        <ul class="space-y-2.5 text-white/75">
                            @foreach($navServices as $s)
                                <li><a href="{{ route('services.show', $s['slug']) }}" class="hover:text-crimson transition">{{ $s['short_title'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-mono-tech text-[10px] uppercase text-white/40 mb-4">Platforms</h3>
                        <ul class="space-y-2.5 text-white/75">
                            <li><a href="{{ route('products.index') }}" class="text-white font-semibold hover:text-crimson transition">All Platforms</a></li>
                            @foreach($navProducts as $p)
                                <li><a href="{{ route('products.show', $p['slug']) }}" class="hover:text-crimson transition">{{ $p['name'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-mono-tech text-[10px] uppercase text-white/40 mb-4">Company</h3>
                        <ul class="space-y-2.5 text-white/75">
                            <li><a href="{{ route('about') }}" class="hover:text-crimson transition">About &amp; Story</a></li>
                            <li><a href="{{ route('smb.index') }}" class="hover:text-crimson transition">SMB Services</a></li>
                            <li><a href="{{ route('partners') }}" class="hover:text-crimson transition">Cloud Partners</a></li>
                            <li><a href="{{ route('case-studies') }}" class="hover:text-crimson transition">Impact Studies</a></li>
                            <li><a href="{{ route('blog.index') }}" class="hover:text-crimson transition">Blog &amp; Dispatches</a></li>
                            <li><a href="{{ route('careers') }}" class="hover:text-crimson transition">Careers</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-crimson transition">Contact Desk</a></li>
                            <li><a href="{{ route('admin.login') }}" class="hover:text-crimson transition text-white/50">Admin Portal ↗</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-mono-tech text-[10px] uppercase text-white/40 mb-4">Social &amp; Direct</h3>
                        <ul class="space-y-2.5 text-white/75">
                            @foreach($navCompany['socials'] as $soc)
                                <li>
                                    <a href="{{ $soc['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 hover:text-crimson transition">
                                        <span>{{ $soc['name'] }}</span>
                                        <span class="text-[10px] opacity-60">↗</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="mt-5 pt-4 border-t border-white/10 space-y-1.5">
                            <a href="mailto:{{ $navCompany['email'] }}" class="block text-white hover:text-crimson transition font-medium">{{ $navCompany['email'] }}</a>
                            <a href="tel:{{ $navCompany['phone'] }}" class="block text-white/65 hover:text-crimson transition font-mono-tech">{{ $navCompany['phone'] }}</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Offices & Statutory Registration Strip --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 py-8 border-b border-white/10 text-xs text-white/55">
                @foreach($navCompany['offices'] as $office)
                    <div>
                        <span class="font-mono-tech text-[10px] uppercase text-crimson block mb-1">{{ $office['label'] }}</span>
                        <p class="leading-relaxed">{{ $office['address'] }}</p>
                        <p class="mt-1 font-mono-tech text-[10px] text-white/35">{{ $office['coords'] }} · {{ $office['hours'] }}</p>
                    </div>
                @endforeach
                <div class="md:text-right">
                    <span class="font-mono-tech text-[10px] uppercase text-white/40 block mb-1">Corporate Registry</span>
                    <p class="font-mono-tech text-[11px] text-white/75">CIN: {{ $navCompany['cin'] }}</p>
                    <p class="font-mono-tech text-[11px] text-white/75 mt-0.5">GSTIN: {{ $navCompany['gst'] }}</p>
                    <p class="mt-1 text-[11px] text-white/40">Channel Partner: <a href="{{ $navCompany['channel_partner']['url'] }}" target="_blank" rel="noopener" class="text-white/70 hover:text-crimson underline underline-offset-2">Sumwave.ai</a></p>
                </div>
            </div>

            {{-- Giant Architectural Wordmark (fits 100% with animated letter reveal) --}}
            <div class="pt-8 sm:pt-10 pb-5 overflow-hidden select-none">
                <div id="footer-wordmark" class="font-display font-bold uppercase leading-[0.9] tracking-[-0.035em] text-white text-[clamp(2.6rem,11vw,9.5rem)] w-full flex items-center justify-between whitespace-nowrap" aria-label="DAXTON.ITSS">
                    @foreach(str_split('DAXTON') as $ch)
                        <span class="footer-char inline-block transition-all duration-300 hover:-translate-y-2 hover:text-crimson cursor-default">{{ $ch }}</span>
                    @endforeach
                    <span class="footer-char footer-dot inline-block text-crimson transition-transform duration-300 hover:scale-125 cursor-default">.</span>
                    @foreach(str_split('ITSS') as $ch)
                        <span class="footer-char inline-block transition-all duration-300 hover:-translate-y-2 hover:text-crimson cursor-default">{{ $ch }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Bottom Legal Bar --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-white/10 font-mono-tech text-[10px] uppercase text-white/40">
                <span>© {{ date('Y') }} {{ $navCompany['legal_name'] }} · All Rights Reserved.</span>
                <span>Crafted in Pune &amp; Satara, Maharashtra, India</span>
            </div>
        </div>
    </footer>

    {{-- Instagram Lightbox Modal (mobile-friendly scrolling) --}}
    <div id="dx-lightbox" class="hidden fixed inset-0 z-[140] bg-ink/95 backdrop-blur-md items-center justify-center p-3 sm:p-8" role="dialog" aria-modal="true">
        <button data-lightbox-close type="button" class="fixed top-4 right-4 z-10 h-11 w-11 bg-ink/80 border border-white/25 text-white hover:bg-crimson hover:border-crimson transition flex items-center justify-center">✕</button>
        <div class="max-w-4xl w-full max-h-[90svh] overflow-y-auto grid grid-cols-1 md:grid-cols-12 bg-graphite border border-white/15">
            <div class="md:col-span-7 bg-black flex items-center justify-center max-h-[45svh] md:max-h-[75vh] overflow-hidden">
                <img id="dx-lightbox-img" src="" alt="Daxton ITSS Instagram Preview" class="h-full w-full object-cover">
            </div>
            <div class="md:col-span-5 p-5 sm:p-8 flex flex-col justify-between text-paper">
                <div>
                    <div class="flex items-center gap-3 pb-4 border-b border-white/12">
                        <img src="{{ asset('images/logo-dark.png') }}" alt="Daxton ITSS" class="h-8 w-8 object-contain">
                        <div>
                            <div class="text-xs font-bold">@daxtonitss</div>
                            <div id="dx-lightbox-tag" class="font-mono-tech text-[10px] uppercase text-crimson">STUDIO</div>
                        </div>
                    </div>
                    <p id="dx-lightbox-caption" class="mt-4 sm:mt-5 text-sm leading-relaxed text-white/80"></p>
                </div>
                <div class="mt-6 sm:mt-8 flex flex-col gap-2.5">
                    <a href="https://www.instagram.com/daxtonitss" target="_blank" rel="noopener" class="w-full text-center bg-crimson py-3 font-mono-tech text-[11px] font-semibold uppercase tracking-wider text-white hover:bg-white hover:text-ink transition">Open on Instagram ↗</a>
                    <button data-lightbox-close type="button" class="w-full border border-white/20 py-2.5 font-mono-tech text-[10px] uppercase text-white/70 hover:text-white transition">Close Preview</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Floating Appi AI Assistant (mobile full-width safe drawer) --}}
    <div class="fixed bottom-4 right-4 sm:bottom-5 sm:right-5 z-[95]">
        <button id="appi-toggle" type="button" data-magnetic class="group flex items-center gap-2 sm:gap-2.5 rounded-full bg-ink text-white border border-white/20 px-5 py-3 sm:px-6 sm:py-3.5 shadow-2xl hover:bg-crimson hover:border-crimson transition-colors duration-300 cursor-pointer">
            <span class="live-dot"></span>
            <span class="font-mono-tech text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider">Appi AI</span>
        </button>

        <div id="appi-drawer" class="hidden fixed inset-x-3 bottom-[68px] sm:absolute sm:inset-x-auto sm:bottom-16 sm:right-0 sm:w-[370px] rounded-2xl bg-paper border border-ink/20 shadow-2xl overflow-hidden">
            <div class="bg-ink text-white px-4 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="live-dot"></span>
                    <div>
                        <div class="font-display text-sm font-bold leading-none">Appi AI</div>
                        <div class="font-mono-tech text-[9px] uppercase text-white/55 mt-0.5">Daxton ITSS Assistant</div>
                    </div>
                </div>
                <button id="appi-close" type="button" class="text-white/60 hover:text-white text-sm">✕</button>
            </div>

            <div id="appi-messages" class="h-[250px] overflow-y-auto p-4 space-y-3 bg-paper" data-lenis-prevent>
                <div class="mr-auto max-w-[90%] rounded-xl bg-white border border-ink/10 text-ink px-3.5 py-2.5 text-xs leading-relaxed">
                    Hello! I’m <strong>Appi AI v2</strong>, connected live to Daxton ITSS. Ask about our SaaS suite, Digital Marketing Agency, live jobs, Instagram, or drop a callback request!
                </div>
            </div>

            {{-- Inline Lead Capture (revealed when relevant) --}}
            <form id="appi-lead-form" class="hidden border-t border-ink/10 bg-white p-3 space-y-2">
                <div class="flex items-center justify-between font-mono-tech text-[9px] uppercase text-crimson font-semibold">
                    <span>Request Callback</span>
                    <button type="button" onclick="document.getElementById('appi-lead-form').classList.add('hidden')" class="text-muted">✕</button>
                </div>
                <div class="grid grid-cols-2 gap-1.5">
                    <input type="text" id="al-name" required placeholder="Name *" class="border border-ink/20 px-2.5 py-1.5 text-[11px] rounded">
                    <input type="tel" id="al-phone" placeholder="Phone" class="border border-ink/20 px-2.5 py-1.5 text-[11px] rounded">
                </div>
                <div class="flex gap-1.5">
                    <input type="email" id="al-email" required placeholder="Work Email *" class="w-full border border-ink/20 px-2.5 py-1.5 text-[11px] rounded">
                    <button type="submit" class="shrink-0 rounded-full bg-crimson text-white px-3.5 py-1.5 font-mono-tech text-[9px] uppercase font-semibold cursor-pointer">Send</button>
                </div>
            </form>

            <div id="appi-chips" class="px-3 py-2 border-t border-ink/10 bg-stone/60 flex flex-wrap gap-1.5">
                <button type="button" data-appi-chip="Digital Marketing Agency" class="rounded-full text-[10px] font-mono-tech border border-ink/15 bg-white px-3 py-1 hover:bg-crimson hover:text-white hover:border-crimson transition">Agency</button>
                <button type="button" data-appi-chip="Tell me about ManPlanDx" class="rounded-full text-[10px] font-mono-tech border border-ink/15 bg-white px-3 py-1 hover:bg-crimson hover:text-white hover:border-crimson transition">ManPlanDx</button>
                <button type="button" data-appi-chip="Open Jobs" class="rounded-full text-[10px] font-mono-tech border border-ink/15 bg-white px-3 py-1 hover:bg-crimson hover:text-white hover:border-crimson transition">Jobs</button>
                <button type="button" data-appi-chip="Book a Demo" class="rounded-full text-[10px] font-mono-tech border border-ink/15 bg-white px-3 py-1 hover:bg-crimson hover:text-white hover:border-crimson transition">Demo</button>
            </div>

            <form id="appi-form" class="flex border-t border-ink/15 bg-white">
                <input id="appi-input" type="text" placeholder="Ask Appi AI anything..." class="w-full px-3.5 py-3 text-xs text-ink placeholder:text-ink/40 focus:outline-none">
                <button type="submit" class="bg-ink text-white px-4 font-mono-tech text-[10px] uppercase font-semibold hover:bg-crimson transition">Send</button>
            </form>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
