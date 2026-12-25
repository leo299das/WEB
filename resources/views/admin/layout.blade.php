<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Suite — Daxton ITSS')</title>
    <link rel="icon" href="{{ asset('images/logo01.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink antialiased min-h-screen flex">
    {{-- Mobile Overlay --}}
    <div id="admin-sb-backdrop" class="hidden fixed inset-0 z-40 bg-ink/70 lg:hidden" onclick="toggleAdminSidebar()"></div>

    {{-- Left Architectural Sidebar --}}
    <aside id="admin-sidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-[250px] shrink-0 bg-ink text-paper flex flex-col justify-between border-r border-white/10 -translate-x-full lg:translate-x-0 transition-transform duration-300 overflow-y-auto">
        <div class="p-5">
            {{-- Brand --}}
            <div class="flex items-center justify-between pb-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-dark.png') }}" alt="Daxton ITSS" class="h-8 w-8 object-contain">
                    <div class="leading-none">
                        <span class="font-display text-sm font-bold uppercase tracking-tight block">Daxton Admin</span>
                        <span class="font-mono-tech text-[9px] uppercase text-crimson">Enterprise Suite</span>
                    </div>
                </a>
                <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-white/60 hover:text-white">✕</button>
            </div>

            {{-- Nav Sections --}}
            @php
                $navLink = fn (string $route, string $label, string $icon, array $params = [], ?bool $activeOverride = null) =>
                    '<a href="' . route($route, $params) . '" class="flex items-center gap-2.5 px-3 py-2 text-xs rounded-lg transition ' .
                    (($activeOverride ?? request()->routeIs($route)) ? 'bg-crimson text-white font-semibold' : 'text-white/70 hover:bg-white/8 hover:text-white') .
                    '"><span class="text-[11px] font-mono-tech w-4 text-center">' . $icon . '</span><span>' . $label . '</span></a>';
            @endphp

            <div class="mt-5 space-y-5 text-xs">
                <div>
                    <div class="px-3 mb-1.5 font-mono-tech text-[9px] uppercase text-white/35 tracking-wider">Command</div>
                    <div class="space-y-0.5">
                        {!! $navLink('admin.dashboard', 'Overview & Analytics', '◈', ['tab' => 'overview'], request()->routeIs('admin.dashboard') && request('tab', 'overview') === 'overview') !!}
                        {!! $navLink('admin.dashboard', 'Leads & Kanban', '▤', ['tab' => 'inquiries'], request()->routeIs('admin.dashboard') && request('tab') === 'inquiries') !!}
                        {!! $navLink('admin.expenses', 'Daxfyn Finance', '₹') !!}
                        {!! $navLink('admin.forecast', 'Profit, GST & Forecast', '↗') !!}
                        {!! $navLink('admin.agency', 'Marketing Agency', '◎') !!}
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-1.5 font-mono-tech text-[9px] uppercase text-white/35 tracking-wider">HR &amp; AI Lab</div>
                    <div class="space-y-0.5">
                        {!! $navLink('admin.dashboard', 'Applications', '✦', ['tab' => 'applications'], request()->routeIs('admin.dashboard') && request('tab') === 'applications') !!}
                        {!! $navLink('admin.jobs', 'Job Openings', '⊞') !!}
                        {!! $navLink('admin.dashboard', 'AI Eval & Builder', '◆', ['tab' => 'evaluations'], request()->routeIs('admin.dashboard') && in_array(request('tab'), ['evaluations','builders'])) !!}
                        {!! $navLink('admin.dashboard', 'Appi AI Logs', '◉', ['tab' => 'chats'], request()->routeIs('admin.dashboard') && request('tab') === 'chats') !!}
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-1.5 font-mono-tech text-[9px] uppercase text-white/35 tracking-wider">Content</div>
                    <div class="space-y-0.5">
                        {!! $navLink('admin.blogs', 'Blogs CMS', '✎') !!}
                        {!! $navLink('admin.instagram', 'Instagram Hub', '▣') !!}
                        {!! $navLink('admin.dashboard', 'Subscribers', '✉', ['tab' => 'subscribers'], request()->routeIs('admin.dashboard') && request('tab') === 'subscribers') !!}
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-1.5 font-mono-tech text-[9px] uppercase text-white/35 tracking-wider">System</div>
                    <div class="space-y-0.5">
                        {!! $navLink('admin.team', 'Team & RBAC', '⚐') !!}
                        {!! $navLink('admin.audit-logs', 'Audit Logs', '≡') !!}
                        {!! $navLink('admin.settings', 'Site Settings', '⚙') !!}
                        {!! $navLink('admin.dashboard', 'Trash Bin', '⌫', ['tab' => 'trash'], request()->routeIs('admin.dashboard') && request('tab') === 'trash') !!}
                    </div>
                </div>
            </div>
        </div>

        {{-- Signed-in User Footer --}}
        <div class="p-4 border-t border-white/10 space-y-3">
            <div class="px-2">
                <div class="text-xs font-semibold truncate">{{ auth()->user()->name }}</div>
                <div class="font-mono-tech text-[9px] uppercase text-crimson">{{ str_replace('_', ' ', auth()->user()->role ?? 'super admin') }}</div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('home') }}" target="_blank" class="flex-1 text-center rounded-full border border-white/20 py-1.5 font-mono-tech text-[9px] uppercase text-white/75 hover:bg-white hover:text-ink transition">Live ↗</a>
                <form action="{{ route('admin.logout') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full rounded-full bg-white/10 py-1.5 font-mono-tech text-[9px] uppercase text-white hover:bg-crimson transition cursor-pointer">Sign Out</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main Content Column --}}
    <div class="flex-1 min-w-0 flex flex-col">
        {{-- Mobile Top Bar --}}
        <header class="lg:hidden sticky top-0 z-30 bg-ink text-paper h-14 px-4 flex items-center justify-between border-b border-white/10">
            <button type="button" onclick="toggleAdminSidebar()" class="h-9 w-9 border border-white/20 flex items-center justify-center">☰</button>
            <span class="font-display text-sm font-bold uppercase">Daxton Admin</span>
            <a href="{{ route('home') }}" target="_blank" class="font-mono-tech text-[10px] uppercase text-crimson">Live ↗</a>
        </header>

        {{-- Toast Feedback --}}
        @if(session('success'))
            <div class="px-4 sm:px-8 pt-5">
                <div class="border-l-4 border-crimson bg-ink text-paper px-5 py-3 flex items-center justify-between gap-4 text-xs">
                    <span><strong class="font-mono-tech uppercase text-crimson mr-2">Done</strong> {{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-white/50 hover:text-white">✕</button>
                </div>
            </div>
        @endif
        @if($errors->any())
            <div class="px-4 sm:px-8 pt-5">
                <div class="border-l-4 border-amber-500 bg-amber-50 text-ink px-5 py-3 text-xs">
                    <strong class="font-mono-tech uppercase mr-1">Check input:</strong> {{ $errors->first() }}
                </div>
            </div>
        @endif

        <main class="flex-1 px-4 sm:px-8 py-7 max-w-[1440px] w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sb = document.getElementById('admin-sidebar');
            const bd = document.getElementById('admin-sb-backdrop');
            sb.classList.toggle('-translate-x-full');
            bd.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
