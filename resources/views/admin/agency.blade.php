@extends('admin.layout')

@section('title', 'Digital Marketing Agency Suite — Daxton ITSS')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-ink/15">
    <div>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">Daxton Digital · Agency Management</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Marketing Agency Hub</h1>
    </div>
    <div class="flex flex-nowrap overflow-x-auto no-scrollbar gap-2">
        @foreach(['clients' => 'Clients & Retainers', 'campaigns' => 'Ad Campaigns & CPL', 'calendar' => 'Content Calendar'] as $k => $lbl)
            <a href="{{ route('admin.agency', ['tab' => $k]) }}" class="shrink-0 rounded-full px-4 py-2 font-mono-tech text-[10px] uppercase border {{ $tab === $k ? 'bg-ink text-paper border-ink font-semibold' : 'bg-white border-ink/20 hover:border-ink' }}">{{ $lbl }}</a>
        @endforeach
    </div>
</div>

{{-- Agency KPIs --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
    <div class="bg-ink text-paper p-5">
        <div class="font-mono-tech text-[9px] uppercase text-crimson">Active MRR</div>
        <div class="mt-2 font-display text-3xl font-bold tabular-nums">₹{{ number_format($stats['mrr']) }}</div>
        <div class="text-[11px] text-white/55 mt-0.5">{{ $stats['clients_active'] }} active clients</div>
    </div>
    <div class="bg-white border border-ink/15 p-5">
        <div class="font-mono-tech text-[9px] uppercase text-muted">Ad Spend / Budget</div>
        <div class="mt-2 font-display text-3xl font-bold tabular-nums">₹{{ number_format($stats['ad_spent'] / 1000, 1) }}K</div>
        <div class="text-[11px] text-muted mt-0.5">of ₹{{ number_format($stats['ad_budget'] / 1000, 1) }}K budget</div>
    </div>
    <div class="bg-white border border-ink/15 p-5">
        <div class="font-mono-tech text-[9px] uppercase text-emerald-700">Total Leads Driven</div>
        <div class="mt-2 font-display text-3xl font-bold tabular-nums">{{ $stats['total_leads'] }}</div>
        <div class="text-[11px] text-muted mt-0.5">Avg CPL: ₹{{ number_format($stats['avg_cpl']) }}</div>
    </div>
    <div class="bg-white border border-ink/15 p-5">
        <div class="font-mono-tech text-[9px] uppercase text-muted">Pending Deliverables</div>
        <div class="mt-2 font-display text-3xl font-bold tabular-nums">{{ $stats['scheduled_posts'] }}</div>
        <div class="text-[11px] text-muted mt-0.5">Reels, Carousels &amp; Ads</div>
    </div>
</div>

{{-- TAB: CLIENTS --}}
@if($tab === 'clients')
    <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form action="{{ route('admin.agency.clients.store') }}" method="POST" class="lg:col-span-4 bg-white border border-ink/15 p-6 space-y-3">
            @csrf
            <h2 class="font-display text-lg font-bold">Onboard Agency Client</h2>
            <input type="text" name="name" required placeholder="Brand / Client Name *" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
            <div class="grid grid-cols-2 gap-2.5">
                <input type="text" name="industry" placeholder="Industry" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                <input type="text" name="instagram_handle" placeholder="@instagram" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <input type="text" name="contact_name" placeholder="Contact Person" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                <input type="text" name="contact_phone" placeholder="+91 Phone" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <input type="number" name="monthly_retainer" required placeholder="Retainer ₹/mo *" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                <select name="status" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                    <option value="active">Active</option><option value="onboarding">Onboarding</option><option value="paused">Paused</option><option value="completed">Completed</option>
                </select>
            </div>
            <input type="text" name="services_scope" placeholder="Scope (Reels, Meta Ads, SEO...)" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
            <input type="text" name="account_manager" placeholder="Account Manager" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-2.5 font-mono-tech text-[11px] font-semibold uppercase hover:bg-ink transition cursor-pointer">Add Client</button>
        </form>

        <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
            @foreach($clients as $c)
                <div class="bg-white border border-ink/15 p-5 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="rounded-full px-2 py-0.5 font-mono-tech text-[9px] uppercase {{ $c->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-stone text-muted' }}">{{ $c->status }}</span>
                            <h3 class="mt-2 font-display text-xl font-bold">{{ $c->name }}</h3>
                            <div class="text-[11px] text-muted">{{ $c->industry }} @if($c->instagram_handle)· <span class="text-crimson font-mono-tech">{{ $c->instagram_handle }}</span>@endif</div>
                        </div>
                        <div class="text-right font-display text-xl font-bold">₹{{ number_format((float)$c->monthly_retainer / 1000) }}K<span class="block font-mono-tech text-[9px] font-normal text-muted">/month</span></div>
                    </div>
                    <p class="text-xs text-muted">{{ $c->services_scope }}</p>
                    <div class="pt-3 border-t border-ink/10 flex items-center justify-between font-mono-tech text-[10px] text-muted">
                        <span>{{ $c->campaigns_count }} campaigns · {{ $c->calendar_items_count }} posts</span>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick='openClientEdit(@json($c))' class="text-ink hover:text-crimson uppercase cursor-pointer">Edit</button>
                            <form action="{{ route('admin.agency.clients.delete', $c) }}" method="POST" onsubmit="return confirm('Delete client?')">@csrf @method('DELETE')<button class="text-crimson hover:underline uppercase cursor-pointer">Remove</button></form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- TAB: CAMPAIGNS --}}
@if($tab === 'campaigns')
    <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form action="{{ route('admin.agency.campaigns.store') }}" method="POST" class="lg:col-span-4 bg-white border border-ink/15 p-6 space-y-3">
            @csrf
            <h2 class="font-display text-lg font-bold">Launch Ad Campaign</h2>
            <select name="agency_client_id" required class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
                @foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
            </select>
            <input type="text" name="name" required placeholder="Campaign Name *" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
            <select name="platform" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
                <option>Meta / Instagram</option><option>Google Ads</option><option>SEO</option><option>LinkedIn</option><option>YouTube</option>
            </select>
            <div class="grid grid-cols-2 gap-2.5">
                <input type="number" name="budget" required placeholder="Budget ₹" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                <input type="number" name="spent" placeholder="Spent ₹" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
            </div>
            <div class="grid grid-cols-3 gap-2">
                <input type="number" name="impressions" placeholder="Impr." class="border border-ink/25 bg-paper px-2.5 py-2 text-xs">
                <input type="number" name="clicks" placeholder="Clicks" class="border border-ink/25 bg-paper px-2.5 py-2 text-xs">
                <input type="number" name="leads_generated" placeholder="Leads" class="border border-ink/25 bg-paper px-2.5 py-2 text-xs">
            </div>
            <select name="status" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
                <option value="live">Live</option><option value="planning">Planning</option><option value="paused">Paused</option><option value="completed">Completed</option>
            </select>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-2.5 font-mono-tech text-[11px] font-semibold uppercase hover:bg-ink transition cursor-pointer">Save Campaign</button>
        </form>

        <div class="lg:col-span-8 bg-white border border-ink/15 overflow-x-auto">
            <table class="w-full text-left text-xs min-w-[680px]">
                <thead class="bg-stone border-b border-ink/15 font-mono-tech text-[10px] uppercase text-muted">
                    <tr><th class="px-4 py-3">Campaign</th><th class="px-4 py-3">Platform</th><th class="px-4 py-3">Spend / Budget</th><th class="px-4 py-3">Leads</th><th class="px-4 py-3">CPL</th><th class="px-4 py-3 text-right">Del</th></tr>
                </thead>
                <tbody class="divide-y divide-ink/10">
                    @foreach($campaigns as $camp)
                        <tr>
                            <td class="px-4 py-3.5"><div class="font-semibold">{{ $camp->name }}</div><div class="text-[10px] text-muted">{{ $camp->client?->name }}</div></td>
                            <td class="px-4 py-3.5 font-mono-tech text-[10px]">{{ $camp->platform }}</td>
                            <td class="px-4 py-3.5 font-mono-tech">₹{{ number_format((float)$camp->spent) }} / <span class="text-muted">₹{{ number_format((float)$camp->budget) }}</span></td>
                            <td class="px-4 py-3.5 font-display text-lg font-bold">{{ $camp->leads_generated }}</td>
                            <td class="px-4 py-3.5 font-mono-tech font-semibold text-crimson">{{ $camp->cpl ? '₹' . number_format($camp->cpl) : '—' }}</td>
                            <td class="px-4 py-3.5 text-right space-x-2 whitespace-nowrap">
                                <button type="button" onclick='openCampEdit(@json($camp))' class="text-ink hover:text-crimson text-[10px] font-mono-tech uppercase cursor-pointer">Edit</button>
                                <form action="{{ route('admin.agency.campaigns.delete', $camp) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-muted hover:text-crimson text-[10px] font-mono-tech uppercase cursor-pointer">Del</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- TAB: CONTENT CALENDAR --}}
@if($tab === 'calendar')
    <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form action="{{ route('admin.agency.calendar.store') }}" method="POST" class="lg:col-span-4 bg-white border border-ink/15 p-6 space-y-3">
            @csrf
            <h2 class="font-display text-lg font-bold">Schedule Content Piece</h2>
            <select name="agency_client_id" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
                <option value="">Daxton Internal Brand</option>
                @foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
            </select>
            <input type="text" name="title" required placeholder="Title (e.g. Diwali Offer Reel)" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
            <div class="grid grid-cols-2 gap-2.5">
                <select name="platform" class="border border-ink/25 bg-paper px-3 py-2 text-xs"><option>Instagram</option><option>LinkedIn</option><option>Meta Ads</option><option>YouTube</option><option>Blog</option></select>
                <select name="content_type" class="border border-ink/25 bg-paper px-3 py-2 text-xs"><option>Reel</option><option>Carousel</option><option>Post</option><option>Story</option><option>Ad</option></select>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <input type="date" name="publish_date" value="{{ date('Y-m-d') }}" required class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                <select name="status" class="border border-ink/25 bg-paper px-3 py-2 text-xs"><option value="idea">Idea</option><option value="design">Design</option><option value="review">Review</option><option value="scheduled">Scheduled</option><option value="posted">Posted</option></select>
            </div>
            <input type="text" name="owner" placeholder="Owner (e.g. Aarav)" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-2.5 font-mono-tech text-[11px] font-semibold uppercase hover:bg-ink transition cursor-pointer">Add Deliverable</button>
        </form>

        <div class="lg:col-span-8 bg-white border border-ink/15 divide-y divide-ink/10">
            @foreach($calendar as $item)
                <div class="p-4 flex flex-wrap items-center justify-between gap-4 text-xs">
                    <div>
                        <div class="flex items-center gap-2 font-mono-tech text-[9px] uppercase">
                            <span class="bg-crimson text-white px-2 py-0.5">{{ $item->content_type }}</span>
                            <span class="text-muted">{{ $item->platform }} · {{ $item->publish_date?->format('M d, Y') }}</span>
                        </div>
                        <div class="mt-1 font-semibold text-sm">{{ $item->title }}</div>
                        <div class="text-[11px] text-muted">{{ $item->client?->name ?: 'Daxton ITSS Brand' }} @if($item->owner)· Owner: {{ $item->owner }}@endif</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.agency.calendar.status', $item) }}" method="POST">@csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="border border-ink/20 bg-paper px-2.5 py-1 font-mono-tech text-[10px] uppercase">
                                @foreach(['idea','design','review','scheduled','posted'] as $st)<option value="{{ $st }}" @selected($item->status === $st)>{{ $st }}</option>@endforeach
                            </select>
                        </form>
                        <button type="button" onclick='openCalEdit(@json($item))' class="rounded-full border border-ink/20 px-2.5 py-1 text-[9px] font-mono-tech uppercase cursor-pointer">Edit</button>
                        <form action="{{ route('admin.agency.calendar.delete', $item) }}" method="POST">@csrf @method('DELETE')<button class="text-crimson font-mono-tech text-[10px] uppercase cursor-pointer">Del</button></form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Edit Client Modal --}}
<div id="cl-edit-modal" class="hidden fixed inset-0 z-50 bg-ink/75 items-center justify-center p-4"><div class="bg-paper border border-ink/20 max-w-md w-full p-6 relative"><button type="button" onclick="this.parentElement.parentElement.classList.add('hidden');this.parentElement.parentElement.classList.remove('flex')" class="absolute top-4 right-4 text-muted">✕</button><h3 class="font-display text-xl font-bold mb-3">Edit Client</h3><form id="cl-edit-form" method="POST" class="space-y-2.5">@csrf @method('PUT')<input id="cl-name" name="name" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"><div class="grid grid-cols-2 gap-2"><input id="cl-ret" name="monthly_retainer" type="number" required class="border border-ink/25 bg-white px-3 py-2 text-xs"><select id="cl-status" name="status" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option value="onboarding">Onboarding</option><option value="active">Active</option><option value="paused">Paused</option><option value="completed">Completed</option></select></div><input id="cl-ig" name="instagram_handle" placeholder="@handle" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"><input id="cl-scope" name="services_scope" placeholder="Scope" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"><button type="submit" class="w-full rounded-full bg-crimson text-white py-2.5 font-mono-tech text-[10px] uppercase cursor-pointer">Update Client</button></form></div></div>

{{-- Edit Campaign Modal --}}
<div id="cp-edit-modal" class="hidden fixed inset-0 z-50 bg-ink/75 items-center justify-center p-4"><div class="bg-paper border border-ink/20 max-w-md w-full p-6 relative"><button type="button" onclick="this.parentElement.parentElement.classList.add('hidden');this.parentElement.parentElement.classList.remove('flex')" class="absolute top-4 right-4 text-muted">✕</button><h3 class="font-display text-xl font-bold mb-3">Edit Campaign</h3><form id="cp-edit-form" method="POST" class="space-y-2.5">@csrf @method('PUT')<input id="cp-client" type="hidden" name="agency_client_id"><input id="cp-name" name="name" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"><div class="grid grid-cols-2 gap-2"><input id="cp-plat" name="platform" required class="border border-ink/25 bg-white px-3 py-2 text-xs"><select id="cp-status" name="status" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option value="live">Live</option><option value="planning">Planning</option><option value="paused">Paused</option><option value="completed">Completed</option></select></div><div class="grid grid-cols-3 gap-2"><input id="cp-bud" name="budget" type="number" required placeholder="Budget" class="border border-ink/25 bg-white px-2.5 py-2 text-xs"><input id="cp-spent" name="spent" type="number" placeholder="Spent" class="border border-ink/25 bg-white px-2.5 py-2 text-xs"><input id="cp-leads" name="leads_generated" type="number" placeholder="Leads" class="border border-ink/25 bg-white px-2.5 py-2 text-xs"></div><button type="submit" class="w-full rounded-full bg-crimson text-white py-2.5 font-mono-tech text-[10px] uppercase cursor-pointer">Update Campaign</button></form></div></div>

{{-- Edit Calendar Modal --}}
<div id="ca-edit-modal" class="hidden fixed inset-0 z-50 bg-ink/75 items-center justify-center p-4"><div class="bg-paper border border-ink/20 max-w-md w-full p-6 relative"><button type="button" onclick="this.parentElement.parentElement.classList.add('hidden');this.parentElement.parentElement.classList.remove('flex')" class="absolute top-4 right-4 text-muted">✕</button><h3 class="font-display text-xl font-bold mb-3">Edit Deliverable</h3><form id="ca-edit-form" method="POST" class="space-y-2.5">@csrf @method('PUT')<input id="ca-client" type="hidden" name="agency_client_id"><input id="ca-title" name="title" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"><div class="grid grid-cols-2 gap-2"><input id="ca-plat" name="platform" required class="border border-ink/25 bg-white px-3 py-2 text-xs"><input id="ca-type" name="content_type" required class="border border-ink/25 bg-white px-3 py-2 text-xs"></div><div class="grid grid-cols-2 gap-2"><input id="ca-date" type="date" name="publish_date" required class="border border-ink/25 bg-white px-3 py-2 text-xs"><select id="ca-status" name="status" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option value="idea">Idea</option><option value="design">Design</option><option value="review">Review</option><option value="scheduled">Scheduled</option><option value="posted">Posted</option></select></div><input id="ca-owner" name="owner" placeholder="Owner" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"><button type="submit" class="w-full rounded-full bg-crimson text-white py-2.5 font-mono-tech text-[10px] uppercase cursor-pointer">Update Deliverable</button></form></div></div>
@endsection

@push('scripts')
<script>
function openClientEdit(c){document.getElementById('cl-edit-form').action='/admin/agency/clients/'+c.id;document.getElementById('cl-name').value=c.name||'';document.getElementById('cl-ret').value=c.monthly_retainer||0;document.getElementById('cl-status').value=c.status||'active';document.getElementById('cl-ig').value=c.instagram_handle||'';document.getElementById('cl-scope').value=c.services_scope||'';const m=document.getElementById('cl-edit-modal');m.classList.remove('hidden');m.classList.add('flex');}
function openCampEdit(c){document.getElementById('cp-edit-form').action='/admin/agency/campaigns/'+c.id;document.getElementById('cp-client').value=c.agency_client_id;document.getElementById('cp-name').value=c.name||'';document.getElementById('cp-plat').value=c.platform||'';document.getElementById('cp-status').value=c.status||'live';document.getElementById('cp-bud').value=c.budget||0;document.getElementById('cp-spent').value=c.spent||0;document.getElementById('cp-leads').value=c.leads_generated||0;const m=document.getElementById('cp-edit-modal');m.classList.remove('hidden');m.classList.add('flex');}
function openCalEdit(i){document.getElementById('ca-edit-form').action='/admin/agency/calendar/'+i.id;document.getElementById('ca-client').value=i.agency_client_id||'';document.getElementById('ca-title').value=i.title||'';document.getElementById('ca-plat').value=i.platform||'';document.getElementById('ca-type').value=i.content_type||'';document.getElementById('ca-date').value=(i.publish_date||'').slice(0,10);document.getElementById('ca-status').value=i.status||'idea';document.getElementById('ca-owner').value=i.owner||'';const m=document.getElementById('ca-edit-modal');m.classList.remove('hidden');m.classList.add('flex');}
</script>
@endpush
