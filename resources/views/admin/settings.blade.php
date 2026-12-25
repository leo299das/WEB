@extends('admin.layout')

@section('title', 'Site Settings & Security — Daxton ITSS')

@section('content')
<div class="pb-6 border-b border-ink/15">
    <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">Global Config · Applied Live</span>
    <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Site Settings &amp; Password</h1>
</div>

<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.settings.save') }}" method="POST" class="lg:col-span-7 bg-white border border-ink/15 p-7 space-y-4">
        @csrf
        <h2 class="font-display text-xl font-bold">Contact, Socials &amp; Budget</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Phone / WhatsApp</label><input type="text" name="phone" value="{{ $settings['phone'] ?? '' }}" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs"></div>
            <div><label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Contact Email</label><input type="email" name="email" value="{{ $settings['email'] ?? '' }}" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Instagram URL</label><input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs"></div>
            <div><label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">LinkedIn URL</label><input type="url" name="linkedin_url" value="{{ $settings['linkedin_url'] ?? '' }}" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">X (Twitter) URL</label><input type="url" name="x_url" value="{{ $settings['x_url'] ?? '' }}" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs"></div>
            <div><label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Facebook URL</label><input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs"></div>
        </div>
        <div>
            <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Monthly Expense Budget Cap (Daxfyn ₹)</label>
            <input type="number" name="monthly_expense_budget" value="{{ $settings['monthly_expense_budget'] ?? '350000' }}" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Optional Top Announcement Banner</label>
            <input type="text" name="announcement_banner" value="{{ $settings['announcement_banner'] ?? '' }}" placeholder="Leave blank to hide" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
        </div>
        <button type="submit" class="rounded-full bg-crimson text-white px-7 py-3 font-mono-tech text-xs font-semibold uppercase hover:bg-ink transition cursor-pointer">Save Site Settings</button>
    </form>

    <form action="{{ route('admin.settings.password') }}" method="POST" class="lg:col-span-5 bg-white border border-ink/15 p-7 space-y-4 h-fit">
        @csrf
        <h2 class="font-display text-xl font-bold">Change My Password</h2>
        <div><label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Current Password</label><input type="password" name="current_password" required class="w-full border border-ink/25 bg-paper px-3 py-2.5 text-xs"></div>
        <div><label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">New Password</label><input type="password" name="new_password" required class="w-full border border-ink/25 bg-paper px-3 py-2.5 text-xs"></div>
        <div><label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Confirm New Password</label><input type="password" name="new_password_confirmation" required class="w-full border border-ink/25 bg-paper px-3 py-2.5 text-xs"></div>
        <button type="submit" class="w-full rounded-full bg-ink text-paper py-3 font-mono-tech text-xs font-semibold uppercase hover:bg-crimson transition cursor-pointer">Update Password</button>
    </form>
</div>
@endsection
