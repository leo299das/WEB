<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Daxton ITSS</title>
    <link rel="icon" href="{{ asset('images/logo01.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink text-paper min-h-[100svh] grid grid-cols-1 lg:grid-cols-12 antialiased">
    {{-- Left Editorial Visual Panel --}}
    <div class="hidden lg:flex lg:col-span-7 relative overflow-hidden flex-col justify-between p-12 border-r border-white/10">
        <img src="{{ asset('images/hero-campus.jpg') }}" alt="Daxton ITSS Headquarters" class="absolute inset-0 h-full w-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/55 to-ink/70"></div>

        <a href="{{ route('home') }}" class="relative z-10 inline-flex items-center gap-3 w-fit">
            <img src="{{ asset('images/logo-dark.png') }}" alt="Daxton ITSS" class="h-10 w-10 object-contain">
            <span class="font-display text-lg font-bold uppercase tracking-tight">Daxton ITSS<span class="text-crimson">.</span></span>
        </a>

        <div class="relative z-10 max-w-xl">
            <span class="inline-flex items-center gap-2 font-mono-tech text-[10px] uppercase text-crimson font-semibold mb-4">
                <span class="live-dot"></span> Protected Internal Portal
            </span>
            <h1 class="font-display text-5xl font-bold leading-[0.98] tracking-tight">
                HR &amp; Enterprise Leads <span class="font-serif-accent text-crimson font-normal">command center.</span>
            </h1>
            <p class="mt-4 text-sm text-white/70 leading-relaxed">
                Manage enterprise inquiries, career &amp; training applications, AI resume evaluations, AI resume builder UTR verifications, newsletter subscribers, and published blogs directly on MySQL.
            </p>
        </div>

        <div class="relative z-10 flex items-center justify-between font-mono-tech text-[10px] uppercase text-white/45">
            <span>CIN U72900PN2021PTC202497</span>
            <span>Pune · Satara</span>
        </div>
    </div>

    {{-- Right Login Form --}}
    <div class="lg:col-span-5 flex items-center justify-center p-6 sm:p-12 bg-paper text-ink relative">
        <div class="w-full max-w-md">
            <div class="flex items-center justify-between mb-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 lg:hidden">
                    <img src="{{ asset('images/logo01.png') }}" alt="Daxton ITSS" class="h-9 w-9 object-contain">
                    <span class="font-display text-base font-bold uppercase">Daxton ITSS</span>
                </a>
                <a href="{{ route('home') }}" class="font-mono-tech text-[10px] uppercase text-muted hover:text-crimson transition ml-auto">← Back to Website</a>
            </div>

            <div class="border border-ink/15 bg-white p-7 sm:p-10 shadow-sm">
                <div class="flex items-center gap-2 font-mono-tech text-[10px] uppercase text-crimson font-semibold mb-2">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>Protected Portal</span>
                </div>
                <h2 class="font-display text-3xl font-bold tracking-tight">HR &amp; Sales Admin Login</h2>
                <p class="mt-2 text-xs text-muted leading-relaxed">Sign in to manage enterprise inquiries, training applications, resumes, and blogs.</p>

                @if(session('success'))
                    <div class="mt-4 bg-stone border-l-2 border-crimson px-3.5 py-2.5 text-xs text-ink">{{ session('success') }}</div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block font-mono-tech text-[10px] uppercase text-muted mb-1.5">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', 'admin@daxtonitss.com') }}" required autofocus
                               class="w-full border border-ink/25 bg-paper px-4 py-3 text-sm focus:border-crimson focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password" class="block font-mono-tech text-[10px] uppercase text-muted mb-1.5">Password</label>
                        <input id="password" type="password" name="password" required
                               class="w-full border border-ink/25 bg-paper px-4 py-3 text-sm focus:border-crimson focus:outline-none" placeholder="••••••••">
                    </div>

                    <label class="flex items-center gap-2 text-xs text-muted cursor-pointer">
                        <input type="checkbox" name="remember" class="accent-crimson">
                        <span>Keep me signed in on this device</span>
                    </label>

                    <button type="submit" class="w-full rounded-full bg-crimson text-white py-3.5 font-mono-tech text-xs font-semibold uppercase tracking-wider hover:bg-ink transition-colors duration-300 cursor-pointer">
                        Sign In to Portal →
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-ink/10 font-mono-tech text-[10px] text-muted space-y-1">
                    <div class="uppercase text-ink/60 font-semibold">Seeded Local Admin (MySQL)</div>
                    <div>Email: <code class="bg-stone px-1.5 py-0.5 text-ink">admin@daxtonitss.com</code></div>
                    <div>Pass: <code class="bg-stone px-1.5 py-0.5 text-ink">Daxton@2026</code></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
