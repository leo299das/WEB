@extends('admin.layout')

@section('title', 'Admin Overview — Daxton ITSS')

@section('content')
{{-- Page Title & Actions --}}
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 border-b border-ink/15">
    <div>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">Daxton ITSS · Internal Command</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">
            @switch($tab)
                @case('inquiries') Enterprise Leads &amp; Kanban @break
                @case('applications') Career &amp; Academy Applications @break
                @case('evaluations') AI Resume Evaluations @break
                @case('builders') AI Resume Builders @break
                @case('chats') Appi AI v2 Transcripts @break
                @case('subscribers') Email Subscribers @break
                @case('trash') Soft-Deleted Trash Bin @break
                @default Executive Analytics Overview
            @endswitch
        </h1>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.export.inquiries') }}" class="rounded-full border border-ink/25 bg-white px-4 py-2 font-mono-tech text-[10px] uppercase font-semibold hover:border-ink transition">↓ Leads CSV</a>
        <a href="{{ route('admin.export.applications') }}" class="rounded-full border border-ink/25 bg-white px-4 py-2 font-mono-tech text-[10px] uppercase font-semibold hover:border-ink transition">↓ Apps CSV</a>
        <a href="{{ route('admin.expenses') }}" class="rounded-full bg-ink text-paper px-4 py-2 font-mono-tech text-[10px] uppercase font-semibold hover:bg-crimson transition">₹ Daxfyn</a>
        <a href="{{ route('admin.agency') }}" class="rounded-full bg-crimson text-white px-4 py-2 font-mono-tech text-[10px] uppercase font-semibold hover:bg-ink transition">Agency Hub</a>
    </div>
</div>

{{-- ===================================================================== --}}
{{-- OVERVIEW & ANALYTICS                                                  --}}
{{-- ===================================================================== --}}
@if($tab === 'overview')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
        <div class="bg-ink text-paper p-5">
            <div class="font-mono-tech text-[9px] uppercase text-crimson">Open Pipeline Value</div>
            <div class="mt-2 font-display text-3xl font-bold tabular-nums">₹{{ number_format($stats['pipeline_value'] / 100000, 2) }}L</div>
            <div class="text-[11px] text-white/55 mt-1">{{ $stats['inquiries'] }} leads · {{ $stats['inquiries_new'] }} new</div>
        </div>
        <div class="bg-white border border-ink/15 p-5">
            <div class="font-mono-tech text-[9px] uppercase text-emerald-700">Daxfyn Net Cash</div>
            <div class="mt-2 font-display text-3xl font-bold tabular-nums {{ $stats['net'] >= 0 ? 'text-emerald-700' : 'text-crimson' }}">₹{{ number_format($stats['net'] / 1000, 1) }}K</div>
            <div class="text-[11px] text-muted mt-1">In ₹{{ number_format($stats['income'] / 1000) }}K · Out ₹{{ number_format($stats['expense'] / 1000) }}K</div>
        </div>
        <div class="bg-white border border-ink/15 p-5">
            <div class="font-mono-tech text-[9px] uppercase text-crimson">Agency MRR</div>
            <div class="mt-2 font-display text-3xl font-bold tabular-nums">₹{{ number_format($stats['agency_retainer'] / 1000) }}K</div>
            <div class="text-[11px] text-muted mt-1">{{ $stats['agency_leads'] }} ad leads generated</div>
        </div>
        <div class="bg-white border border-ink/15 p-5">
            <div class="font-mono-tech text-[9px] uppercase text-muted">AI &amp; Hiring Activity</div>
            <div class="mt-2 font-display text-3xl font-bold tabular-nums">{{ $stats['chats'] }}</div>
            <div class="text-[11px] text-muted mt-1">Appi chats · {{ $stats['jobs'] }} live jobs · {{ $stats['applications'] }} apps</div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-6">
        <div class="bg-white border border-ink/15 p-6">
            <div class="font-mono-tech text-[10px] uppercase text-muted mb-4">Leads by Pipeline Stage</div>
            <canvas id="chartStatus" height="210"></canvas>
        </div>
        <div class="bg-white border border-ink/15 p-6">
            <div class="font-mono-tech text-[10px] uppercase text-muted mb-4">Leads by Acquisition Source</div>
            <canvas id="chartSource" height="210"></canvas>
        </div>
        <div class="bg-white border border-ink/15 p-6">
            <div class="font-mono-tech text-[10px] uppercase text-muted mb-4">Appi AI Top Topics</div>
            <canvas id="chartTopics" height="210"></canvas>
        </div>
    </div>

    {{-- Quick Recent Leads --}}
    <div class="mt-7 bg-white border border-ink/15">
        <div class="px-6 py-4 border-b border-ink/10 flex items-center justify-between">
            <h2 class="font-display text-lg font-bold">Latest Enterprise Leads</h2>
            <a href="{{ route('admin.dashboard', ['tab' => 'inquiries']) }}" class="font-mono-tech text-[10px] uppercase text-crimson hover:underline">Open Kanban Board →</a>
        </div>
        <div class="divide-y divide-ink/10">
            @foreach($inquiries->take(5) as $inq)
                <div class="px-6 py-3.5 flex flex-wrap items-center justify-between gap-4 text-xs">
                    <div>
                        <span class="font-semibold">{{ $inq->name }}</span>
                        <span class="text-muted"> · {{ $inq->company ?: 'Direct' }}</span>
                        <span class="ml-2 bg-stone px-2 py-0.5 font-mono-tech text-[9px] uppercase">{{ $inq->service_interest }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        @if($inq->estimated_value)<span class="font-mono-tech text-[11px] font-semibold">₹{{ number_format((float)$inq->estimated_value) }}</span>@endif
                        <span class="rounded-full px-2.5 py-0.5 font-mono-tech text-[9px] uppercase bg-ink text-paper">{{ $inq->status }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- ===================================================================== --}}
{{-- LEADS: VISUAL KANBAN + TABLE                                          --}}
{{-- ===================================================================== --}}
@if($tab === 'inquiries')
    <div class="mt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex gap-2 flex-wrap">
            <button type="button" onclick="openModal('create-lead-modal')" class="rounded-full bg-crimson text-white px-4 py-1.5 font-mono-tech text-[10px] uppercase font-semibold hover:bg-ink transition cursor-pointer">+ New Lead</button>
            <a href="{{ route('admin.dashboard', ['tab' => 'inquiries', 'view' => 'kanban', 'q' => $q]) }}" class="rounded-full px-4 py-1.5 font-mono-tech text-[10px] uppercase border {{ $viewMode === 'kanban' ? 'bg-ink text-paper border-ink' : 'bg-white border-ink/20' }}">Kanban Board</a>
            <a href="{{ route('admin.dashboard', ['tab' => 'inquiries', 'view' => 'table', 'q' => $q]) }}" class="rounded-full px-4 py-1.5 font-mono-tech text-[10px] uppercase border {{ $viewMode === 'table' ? 'bg-ink text-paper border-ink' : 'bg-white border-ink/20' }}">Table View</a>
        </div>
        <form action="{{ route('admin.dashboard') }}" method="GET" class="flex gap-2">
            <input type="hidden" name="tab" value="inquiries">
            <input type="hidden" name="view" value="{{ $viewMode }}">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search leads..." class="border border-ink/25 bg-white px-3.5 py-1.5 text-xs focus:border-crimson focus:outline-none">
            <button class="bg-ink text-white px-4 py-1.5 font-mono-tech text-[10px] uppercase hover:bg-crimson">Filter</button>
        </form>
    </div>

    @if($viewMode === 'kanban')
        @php
            $cols = [
                'new' => ['label' => 'New', 'accent' => 'border-crimson'],
                'contacted' => ['label' => 'Contacted', 'accent' => 'border-amber-500'],
                'qualified' => ['label' => 'Qualified', 'accent' => 'border-blue-600'],
                'won' => ['label' => 'Won', 'accent' => 'border-emerald-600'],
                'closed' => ['label' => 'Closed', 'accent' => 'border-ink/30'],
            ];
        @endphp
        <div class="mt-5 grid grid-cols-1 md:grid-cols-3 xl:grid-cols-5 gap-4 items-start">
            @foreach($cols as $statusKey => $col)
                @php $items = $inquiries->where('status', $statusKey); @endphp
                <div class="bg-stone/60 border border-ink/10 p-3 min-h-[260px]">
                    <div class="border-t-2 {{ $col['accent'] }} pt-2 pb-3 flex items-center justify-between font-mono-tech text-[10px] uppercase font-semibold">
                        <span>{{ $col['label'] }}</span>
                        <span class="bg-white px-1.5 py-0.5 text-ink">{{ $items->count() }}</span>
                    </div>
                    <div class="space-y-3">
                        @foreach($items as $inq)
                            @php $waPhone = preg_replace('/\D+/', '', (string) $inq->phone); @endphp
                            <div class="bg-white border border-ink/15 p-3.5 shadow-sm space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="font-semibold text-xs leading-snug">{{ $inq->name }}</div>
                                        <div class="text-[10px] text-muted">{{ $inq->company ?: 'Direct Lead' }}</div>
                                    </div>
                                    <button type="button" onclick='openLeadDrawer(@json($inq))' class="font-mono-tech text-[9px] uppercase text-crimson hover:underline cursor-pointer">Edit</button>
                                </div>
                                <span class="inline-block bg-paper px-1.5 py-0.5 font-mono-tech text-[9px] uppercase">{{ $inq->service_interest }}</span>
                                @if($inq->estimated_value)
                                    <div class="font-mono-tech text-[11px] font-semibold text-ink">₹{{ number_format((float)$inq->estimated_value) }}</div>
                                @endif
                                @if($inq->follow_up_date)
                                    <div class="font-mono-tech text-[9px] text-amber-700">Follow-up: {{ $inq->follow_up_date->format('M d') }}</div>
                                @endif
                                <div class="flex items-center gap-1.5 pt-1 border-t border-ink/10">
                                    @if($waPhone)
                                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hi ' . $inq->name . ', reaching out from Daxton ITSS regarding ' . $inq->service_interest) }}" target="_blank" class="rounded-full bg-emerald-600 text-white px-2 py-0.5 text-[9px] font-mono-tech">WA</a>
                                    @endif
                                    <a href="mailto:{{ $inq->email }}" class="rounded-full bg-ink text-white px-2 py-0.5 text-[9px] font-mono-tech">Mail</a>
                                    <form action="{{ route('admin.inquiries.status', $inq) }}" method="POST" class="ml-auto">
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="border border-ink/15 bg-paper px-1 py-0.5 text-[9px] font-mono-tech uppercase">
                                            @foreach(array_keys($cols) as $st)
                                                <option value="{{ $st }}" @selected($inq->status === $st)>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="mt-5 bg-white border border-ink/15 overflow-x-auto">
            <table class="w-full text-left text-xs min-w-[880px]">
                <thead class="bg-stone border-b border-ink/15 font-mono-tech text-[10px] uppercase text-muted">
                    <tr><th class="px-4 py-3">Lead</th><th class="px-4 py-3">Interest / Source</th><th class="px-4 py-3">Value</th><th class="px-4 py-3">Owner / Follow-up</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-ink/10">
                    @foreach($inquiries as $inq)
                        <tr>
                            <td class="px-4 py-3.5"><div class="font-semibold">{{ $inq->name }}</div><div class="text-[11px] text-muted">{{ $inq->company }} · {{ $inq->email }}</div></td>
                            <td class="px-4 py-3.5"><span class="bg-stone px-2 py-0.5 font-mono-tech text-[10px]">{{ $inq->service_interest }}</span><div class="text-[9px] font-mono-tech uppercase text-muted mt-1">{{ $inq->source_page }} @if($inq->utm_source)· {{ $inq->utm_source }}@endif</div></td>
                            <td class="px-4 py-3.5 font-mono-tech font-semibold">{{ $inq->estimated_value ? '₹' . number_format((float)$inq->estimated_value) : '—' }}</td>
                            <td class="px-4 py-3.5 text-[11px]"><div>{{ $inq->assigned_to ?: 'Unassigned' }}</div><div class="text-muted text-[10px]">{{ $inq->follow_up_date?->format('M d, Y') ?: '' }}</div></td>
                            <td class="px-4 py-3.5"><span class="rounded-full bg-ink text-paper px-2.5 py-0.5 font-mono-tech text-[9px] uppercase">{{ $inq->status }}</span></td>
                            <td class="px-4 py-3.5 text-right space-x-2">
                                <button type="button" onclick='openLeadDrawer(@json($inq))' class="rounded-full border border-ink/25 px-3 py-1 font-mono-tech text-[10px] uppercase cursor-pointer">Manage</button>
                                <form action="{{ route('admin.inquiries.delete', $inq) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-crimson font-mono-tech text-[10px] uppercase cursor-pointer">Trash</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endif

{{-- ===================================================================== --}}
{{-- APPLICATIONS + INTERVIEW SCORING + RESUME DOWNLOAD                    --}}
{{-- ===================================================================== --}}
@if($tab === 'applications')
    <div class="mt-5 flex justify-end">
        <button type="button" onclick="openModal('create-app-modal')" class="rounded-full bg-crimson text-white px-4 py-2 font-mono-tech text-[10px] uppercase font-semibold hover:bg-ink transition cursor-pointer">+ New Application</button>
    </div>
    <div class="mt-3 bg-white border border-ink/15 overflow-x-auto">
        <table class="w-full text-left text-xs min-w-[920px]">
            <thead class="bg-stone border-b border-ink/15 font-mono-tech text-[10px] uppercase text-muted">
                <tr><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">Role / Degree</th><th class="px-4 py-3">Score &amp; Resume</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ink/10">
                @foreach($applications as $app)
                    <tr>
                        <td class="px-4 py-4">
                            <div class="font-semibold">{{ $app->name }}</div>
                            <div class="text-[11px] text-muted">{{ $app->email }} · {{ $app->phone }}</div>
                            <div class="font-mono-tech text-[10px] text-muted">{{ $app->city }} · {{ $app->experience }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="font-medium">{{ $app->role }}</div>
                            <div class="text-[11px] text-muted">{{ $app->graduation_degree }} @if($app->interested_in_ppo) · <span class="text-crimson font-semibold">PPO</span>@endif</div>
                        </td>
                        <td class="px-4 py-4">
                            @if($app->interview_score)<span class="font-display font-bold text-base text-crimson">{{ $app->interview_score }}/5</span>@else<span class="text-muted text-[10px]">Unscored</span>@endif
                            @if($app->resume_path)
                                <a href="{{ route('admin.applications.resume', $app) }}" class="block mt-1 font-mono-tech text-[10px] text-blue-700 underline">↓ {{ $app->resume_original_name ?: 'Resume PDF' }}</a>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <form action="{{ route('admin.applications.status', $app) }}" method="POST">@csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="border border-ink/20 bg-paper px-2 py-1 font-mono-tech text-[10px] uppercase">
                                    @foreach(['received','shortlisted','interviewed','hired','rejected'] as $st)<option value="{{ $st }}" @selected($app->status === $st)>{{ $st }}</option>@endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-4 text-right space-x-2">
                            <button type="button" onclick='openAppDrawer(@json($app))' class="rounded-full border border-ink/25 px-3 py-1 font-mono-tech text-[10px] uppercase cursor-pointer">Score / Notes</button>
                            <form action="{{ route('admin.applications.delete', $app) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-crimson font-mono-tech text-[10px] uppercase cursor-pointer">Trash</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- ===================================================================== --}}
{{-- AI EVALUATIONS & BUILDERS                                             --}}
{{-- ===================================================================== --}}
@if(in_array($tab, ['evaluations', 'builders']))
    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex gap-2">
            <a href="{{ route('admin.dashboard', ['tab' => 'evaluations']) }}" class="rounded-full px-4 py-1.5 font-mono-tech text-[10px] uppercase border {{ $tab === 'evaluations' ? 'bg-ink text-paper border-ink' : 'bg-white border-ink/20' }}">AI Evaluations ({{ $stats['evaluations'] }})</a>
            <a href="{{ route('admin.dashboard', ['tab' => 'builders']) }}" class="rounded-full px-4 py-1.5 font-mono-tech text-[10px] uppercase border {{ $tab === 'builders' ? 'bg-ink text-paper border-ink' : 'bg-white border-ink/20' }}">AI Builders ({{ $stats['builders'] }})</a>
        </div>
        @if($tab === 'evaluations')
            <button type="button" onclick="openEvalModal(null)" class="rounded-full bg-crimson text-white px-4 py-1.5 font-mono-tech text-[10px] uppercase font-semibold hover:bg-ink transition cursor-pointer">+ New Evaluation</button>
        @else
            <button type="button" onclick="openBuilderModal(null)" class="rounded-full bg-crimson text-white px-4 py-1.5 font-mono-tech text-[10px] uppercase font-semibold hover:bg-ink transition cursor-pointer">+ New Builder</button>
        @endif
    </div>
    <div class="mt-4 bg-white border border-ink/15 overflow-x-auto">
        @if($tab === 'evaluations')
            <table class="w-full text-left text-xs min-w-[780px]">
                <thead class="bg-stone border-b border-ink/15 font-mono-tech text-[10px] uppercase text-muted"><tr><th class="px-5 py-3">Candidate</th><th class="px-5 py-3">Designation</th><th class="px-5 py-3">Score</th><th class="px-5 py-3">Payment / UTR</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-ink/10">
                    @foreach($evaluations as $ev)
                        <tr>
                            <td class="px-5 py-3.5"><div class="font-semibold">{{ $ev->name }}</div><div class="text-muted text-[11px]">{{ $ev->email }}</div></td>
                            <td class="px-5 py-3.5">{{ $ev->designation }} · {{ $ev->experience_years }}</td>
                            <td class="px-5 py-3.5 font-display text-lg font-bold text-crimson">{{ $ev->ai_score }}/100</td>
                            <td class="px-5 py-3.5"><span class="rounded-full px-2 py-0.5 font-mono-tech text-[9px] uppercase {{ $ev->payment_status === 'verified' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $ev->payment_status }}</span> <span class="font-mono-tech text-[10px] text-muted ml-1">{{ $ev->utr_number }}</span></td>
                            <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                @if($ev->payment_status !== 'verified')<form action="{{ route('admin.evaluations.verify', $ev) }}" method="POST" class="inline">@csrf<button class="rounded-full bg-emerald-600 text-white px-2.5 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Verify</button></form>@endif
                                <button type="button" onclick='openEvalModal(@json($ev))' class="rounded-full border border-ink/25 px-2.5 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Edit</button>
                                <form action="{{ route('admin.evaluations.delete', $ev) }}" method="POST" class="inline" onsubmit="return confirm('Delete evaluation?')">@csrf @method('DELETE')<button class="text-crimson font-mono-tech text-[9px] uppercase cursor-pointer">Del</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <table class="w-full text-left text-xs min-w-[740px]">
                <thead class="bg-stone border-b border-ink/15 font-mono-tech text-[10px] uppercase text-muted"><tr><th class="px-5 py-3">Candidate</th><th class="px-5 py-3">Target Role</th><th class="px-5 py-3">Status &amp; UTR</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-ink/10">
                    @foreach($builders as $b)
                        <tr>
                            <td class="px-5 py-3.5"><div class="font-semibold">{{ $b->name }}</div><div class="text-muted text-[11px]">{{ $b->email }}</div></td>
                            <td class="px-5 py-3.5">{{ $b->target_role }}</td>
                            <td class="px-5 py-3.5"><span class="rounded-full px-2 py-0.5 font-mono-tech text-[9px] uppercase {{ $b->payment_status === 'verified' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $b->payment_status }}</span> <span class="font-mono-tech text-[10px] text-muted ml-1">{{ $b->utr_number }}</span></td>
                            <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                @if($b->payment_status !== 'verified')<form action="{{ route('admin.builders.verify', $b) }}" method="POST" class="inline">@csrf<button class="rounded-full bg-emerald-600 text-white px-2.5 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Verify</button></form>@endif
                                <button type="button" onclick='openBuilderModal(@json($b))' class="rounded-full border border-ink/25 px-2.5 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Edit</button>
                                <form action="{{ route('admin.builders.delete', $b) }}" method="POST" class="inline" onsubmit="return confirm('Delete builder record?')">@csrf @method('DELETE')<button class="text-crimson font-mono-tech text-[9px] uppercase cursor-pointer">Del</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endif

{{-- ===================================================================== --}}
{{-- APPI AI v2 CHAT TRANSCRIPTS                                           --}}
{{-- ===================================================================== --}}
@if($tab === 'chats')
    <div class="mt-5 flex justify-end">
        <button type="button" onclick="openChatModal(null)" class="rounded-full bg-crimson text-white px-4 py-2 font-mono-tech text-[10px] uppercase font-semibold hover:bg-ink transition cursor-pointer">+ New Q&amp;A Log</button>
    </div>
    <div class="mt-3 bg-white border border-ink/15 divide-y divide-ink/10">
        @forelse($chatLogs as $log)
            <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4 text-xs">
                <div class="space-y-1.5 max-w-3xl">
                    <div class="flex flex-wrap items-center gap-2 font-mono-tech text-[9px] uppercase">
                        <span class="bg-crimson/10 text-crimson px-2 py-0.5 font-semibold">{{ $log->topic }}</span>
                        @if($log->captured_lead)<span class="bg-emerald-100 text-emerald-800 px-2 py-0.5">Lead Captured ✓</span>@endif
                        <span class="text-muted">{{ $log->ip_address }} · {{ $log->created_at?->diffForHumans() }}</span>
                    </div>
                    <div class="font-semibold text-ink">Visitor: {{ $log->user_message }}</div>
                    <div class="text-muted leading-relaxed">Appi AI: {{ Str::limit($log->bot_reply, 220) }}</div>
                </div>
                <div class="flex gap-2 shrink-0">
                    <button type="button" onclick='openChatModal(@json($log))' class="rounded-full border border-ink/25 px-3 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Edit</button>
                    <form action="{{ route('admin.chats.delete', $log) }}" method="POST" onsubmit="return confirm('Delete log?')">@csrf @method('DELETE')<button class="text-crimson font-mono-tech text-[9px] uppercase cursor-pointer">Del</button></form>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-muted text-sm">No chat logs yet.</div>
        @endforelse
    </div>
@endif

{{-- ===================================================================== --}}
{{-- SUBSCRIBERS                                                           --}}
{{-- ===================================================================== --}}
@if($tab === 'subscribers')
    <div class="mt-5 flex justify-end">
        <button type="button" onclick="openSubModal(null)" class="rounded-full bg-crimson text-white px-4 py-2 font-mono-tech text-[10px] uppercase font-semibold hover:bg-ink transition cursor-pointer">+ Add Subscriber</button>
    </div>
    <div class="mt-3 bg-white border border-ink/15 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-stone border-b border-ink/15 font-mono-tech text-[10px] uppercase text-muted"><tr><th class="px-5 py-3">Email</th><th class="px-5 py-3">Source</th><th class="px-5 py-3">Subscribed</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-ink/10">
                @foreach($subscribers as $sub)
                    <tr>
                        <td class="px-5 py-3.5 font-medium">{{ $sub->email }}</td>
                        <td class="px-5 py-3.5 font-mono-tech text-[10px] uppercase text-muted">{{ $sub->source }}</td>
                        <td class="px-5 py-3.5 font-mono-tech text-[10px] text-muted">{{ $sub->created_at?->toDayDateTimeString() }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <button type="button" onclick='openSubModal(@json($sub))' class="rounded-full border border-ink/25 px-3 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Edit</button>
                            <form action="{{ route('admin.subscribers.delete', $sub) }}" method="POST" class="inline" onsubmit="return confirm('Remove subscriber?')">@csrf @method('DELETE')<button class="text-crimson font-mono-tech text-[9px] uppercase cursor-pointer">Del</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- ===================================================================== --}}
{{-- SOFT-DELETED TRASH BIN                                                --}}
{{-- ===================================================================== --}}
@if($tab === 'trash')
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-ink/15 p-5">
            <h2 class="font-display text-lg font-bold mb-4">Trashed Inquiries ({{ $trashedInquiries->count() }})</h2>
            <div class="divide-y divide-ink/10">
                @forelse($trashedInquiries as $ti)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div><div class="font-semibold">{{ $ti->name }}</div><div class="text-muted text-[10px]">{{ $ti->email }} · deleted {{ $ti->deleted_at?->diffForHumans() }}</div></div>
                        <div class="flex gap-2">
                            <form action="{{ route('admin.inquiries.restore', $ti->id) }}" method="POST">@csrf<button class="rounded-full bg-emerald-600 text-white px-3 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Restore</button></form>
                            <form action="{{ route('admin.inquiries.force', $ti->id) }}" method="POST" onsubmit="return confirm('Permanently delete?')">@csrf @method('DELETE')<button class="rounded-full bg-crimson text-white px-3 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Purge</button></form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-muted py-4">Trash bin is empty.</p>
                @endforelse
            </div>
        </div>
        <div class="bg-white border border-ink/15 p-5">
            <h2 class="font-display text-lg font-bold mb-4">Trashed Applications ({{ $trashedApplications->count() }})</h2>
            <div class="divide-y divide-ink/10">
                @forelse($trashedApplications as $ta)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div><div class="font-semibold">{{ $ta->name }}</div><div class="text-muted text-[10px]">{{ $ta->role }}</div></div>
                        <div class="flex gap-2">
                            <form action="{{ route('admin.applications.restore', $ta->id) }}" method="POST">@csrf<button class="rounded-full bg-emerald-600 text-white px-3 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Restore</button></form>
                            <form action="{{ route('admin.applications.force', $ta->id) }}" method="POST" onsubmit="return confirm('Permanently delete?')">@csrf @method('DELETE')<button class="rounded-full bg-crimson text-white px-3 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Purge</button></form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-muted py-4">Trash bin is empty.</p>
                @endforelse
            </div>
        </div>
    </div>
@endif

{{-- Create Lead Modal --}}
<div id="create-lead-modal" class="hidden fixed inset-0 z-50 bg-ink/75 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative max-h-[90svh] overflow-y-auto">
        <button type="button" onclick="closeModal('create-lead-modal')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">Create Record</span>
        <h3 class="mt-1 font-display text-2xl font-bold">New Enterprise Lead</h3>
        <form action="{{ route('admin.inquiries.store') }}" method="POST" class="mt-4 space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3"><input type="text" name="name" required placeholder="Full Name *" class="border border-ink/25 bg-white px-3 py-2 text-xs"><input type="email" name="email" required placeholder="Email *" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <div class="grid grid-cols-2 gap-3"><input type="text" name="phone" placeholder="Phone" class="border border-ink/25 bg-white px-3 py-2 text-xs"><input type="text" name="company" placeholder="Company" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="service_interest" value="Enterprise AI" required placeholder="Interest *" class="border border-ink/25 bg-white px-3 py-2 text-xs">
                <select name="status" class="border border-ink/25 bg-white px-3 py-2 text-xs">@foreach(['new','contacted','qualified','won','closed'] as $st)<option value="{{ $st }}">{{ ucfirst($st) }}</option>@endforeach</select>
            </div>
            <div class="grid grid-cols-2 gap-3"><input type="number" name="estimated_value" placeholder="Est. Value ₹" class="border border-ink/25 bg-white px-3 py-2 text-xs"><input type="date" name="follow_up_date" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <textarea name="message" rows="2" placeholder="Requirement / Message" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase cursor-pointer">Create Lead</button>
        </form>
    </div>
</div>

{{-- Create Application Modal --}}
<div id="create-app-modal" class="hidden fixed inset-0 z-50 bg-ink/75 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative max-h-[90svh] overflow-y-auto">
        <button type="button" onclick="closeModal('create-app-modal')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">Create Record</span>
        <h3 class="mt-1 font-display text-2xl font-bold">New Candidate Application</h3>
        <form action="{{ route('admin.applications.store') }}" method="POST" class="mt-4 space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3"><input type="text" name="name" required placeholder="Name *" class="border border-ink/25 bg-white px-3 py-2 text-xs"><input type="email" name="email" required placeholder="Email *" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <div class="grid grid-cols-2 gap-3"><input type="text" name="phone" required placeholder="Phone *" class="border border-ink/25 bg-white px-3 py-2 text-xs"><input type="text" name="city" placeholder="City" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <input type="text" name="role" required placeholder="Target Role *" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <div class="grid grid-cols-2 gap-3"><input type="text" name="graduation_degree" placeholder="Degree" class="border border-ink/25 bg-white px-3 py-2 text-xs"><select name="status" class="border border-ink/25 bg-white px-3 py-2 text-xs">@foreach(['received','shortlisted','interviewed','hired','rejected'] as $st)<option value="{{ $st }}">{{ ucfirst($st) }}</option>@endforeach</select></div>
            <textarea name="interviewer_notes" rows="2" placeholder="Notes" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase cursor-pointer">Save Application</button>
        </form>
    </div>
</div>

{{-- Universal Evaluation Create/Edit Modal --}}
<div id="eval-modal" class="hidden fixed inset-0 z-50 bg-ink/75 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative">
        <button type="button" onclick="closeModal('eval-modal')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <h3 id="ev-title" class="font-display text-2xl font-bold">AI Evaluation</h3>
        <form id="ev-form" method="POST" class="mt-4 space-y-3">
            @csrf <input type="hidden" name="_method" id="ev-method" value="POST">
            <div class="grid grid-cols-2 gap-3"><input id="ev-name" name="name" required placeholder="Name *" class="border border-ink/25 bg-white px-3 py-2 text-xs"><input id="ev-email" name="email" type="email" required placeholder="Email *" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <div class="grid grid-cols-2 gap-3"><input id="ev-desig" name="designation" placeholder="Designation" class="border border-ink/25 bg-white px-3 py-2 text-xs"><input id="ev-exp" name="experience_years" placeholder="Experience" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <div class="grid grid-cols-3 gap-2">
                <input id="ev-score" name="ai_score" type="number" min="0" max="100" required value="75" placeholder="Score" class="border border-ink/25 bg-white px-3 py-2 text-xs">
                <input id="ev-utr" name="utr_number" placeholder="UTR #" class="border border-ink/25 bg-white px-3 py-2 text-xs">
                <select id="ev-pay" name="payment_status" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option value="pending">Pending</option><option value="verified">Verified</option><option value="failed">Failed</option></select>
            </div>
            <textarea id="ev-sum" name="suitability_summary" rows="2" placeholder="Suitability summary" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase cursor-pointer">Save Evaluation</button>
        </form>
    </div>
</div>

{{-- Universal Builder Create/Edit Modal --}}
<div id="builder-modal" class="hidden fixed inset-0 z-50 bg-ink/75 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative">
        <button type="button" onclick="closeModal('builder-modal')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <h3 id="bd-title" class="font-display text-2xl font-bold">AI Builder Record</h3>
        <form id="bd-form" method="POST" class="mt-4 space-y-3">
            @csrf <input type="hidden" name="_method" id="bd-method" value="POST">
            <div class="grid grid-cols-2 gap-3"><input id="bd-name" name="name" required placeholder="Name *" class="border border-ink/25 bg-white px-3 py-2 text-xs"><input id="bd-email" name="email" type="email" required placeholder="Email *" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <input id="bd-role" name="target_role" required placeholder="Target Role *" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <div class="grid grid-cols-3 gap-2">
                <input id="bd-utr" name="utr_number" placeholder="UTR #" class="border border-ink/25 bg-white px-3 py-2 text-xs">
                <select id="bd-pay" name="payment_status" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option value="pending">Pending</option><option value="verified">Verified</option></select>
                <select id="bd-status" name="status" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option value="draft">Draft</option><option value="generated">Generated</option><option value="verified">Verified</option></select>
            </div>
            <textarea id="bd-notes" name="notes" rows="2" placeholder="Notes" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase cursor-pointer">Save Builder Record</button>
        </form>
    </div>
</div>

{{-- Universal Chat Log Create/Edit Modal --}}
<div id="chat-modal" class="hidden fixed inset-0 z-50 bg-ink/75 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative">
        <button type="button" onclick="closeModal('chat-modal')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <h3 id="ch-title" class="font-display text-2xl font-bold">Appi AI Chat Log</h3>
        <form id="ch-form" method="POST" class="mt-4 space-y-3">
            @csrf <input type="hidden" name="_method" id="ch-method" value="POST">
            <input id="ch-topic" name="topic" required placeholder="Topic (e.g. manplandx)" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <textarea id="ch-msg" name="user_message" rows="2" required placeholder="Visitor message *" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <textarea id="ch-reply" name="bot_reply" rows="3" required placeholder="Appi AI reply *" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase cursor-pointer">Save Log</button>
        </form>
    </div>
</div>

{{-- Universal Subscriber Create/Edit Modal --}}
<div id="sub-modal" class="hidden fixed inset-0 z-50 bg-ink/75 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-md w-full p-7 relative">
        <button type="button" onclick="closeModal('sub-modal')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <h3 id="sb-title" class="font-display text-2xl font-bold">Subscriber</h3>
        <form id="sb-form" method="POST" class="mt-4 space-y-3">
            @csrf <input type="hidden" name="_method" id="sb-method" value="POST">
            <input id="sb-email" name="email" type="email" required placeholder="Email *" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <input id="sb-source" name="source" value="footer" placeholder="Source" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase cursor-pointer">Save Subscriber</button>
        </form>
    </div>
</div>

{{-- Lead Edit Drawer Modal --}}
<div id="lead-drawer" class="hidden fixed inset-0 z-50 bg-ink/75 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative max-h-[90svh] overflow-y-auto">
        <button type="button" onclick="document.getElementById('lead-drawer').classList.add('hidden');document.getElementById('lead-drawer').classList.remove('flex')" class="absolute top-4 right-4 text-muted hover:text-ink text-lg">✕</button>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">Lead Record</span>
        <h3 id="ld-name" class="mt-1 font-display text-2xl font-bold"></h3>
        <p id="ld-msg" class="mt-2 text-xs text-muted leading-relaxed bg-white border border-ink/10 p-3"></p>
        <form id="ld-form" method="POST" class="mt-5 space-y-3">
            @csrf @method('PATCH')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Stage</label>
                    <select id="ld-status" name="status" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
                        @foreach(['new','contacted','qualified','won','closed'] as $st)<option value="{{ $st }}">{{ ucfirst($st) }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Est. Value (₹)</label>
                    <input id="ld-val" type="number" step="0.01" name="estimated_value" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Owner</label>
                    <select id="ld-owner" name="assigned_to" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
                        <option value="">Unassigned</option>
                        @foreach($teamNames as $tn)<option value="{{ $tn }}">{{ $tn }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Follow-up Date</label>
                    <input id="ld-date" type="date" name="follow_up_date" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
                </div>
            </div>
            <div>
                <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Internal Notes</label>
                <textarea id="ld-notes" name="internal_notes" rows="3" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs" placeholder="Call summary, pricing quoted, next step..."></textarea>
            </div>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase hover:bg-ink transition cursor-pointer">Save Lead Updates</button>
        </form>
        <form id="ld-delete" method="POST" class="mt-3 text-center">@csrf @method('DELETE')<button type="submit" class="font-mono-tech text-[10px] uppercase text-crimson hover:underline cursor-pointer">Move Lead to Trash</button></form>
    </div>
</div>

{{-- Application Scoring Drawer Modal --}}
<div id="app-drawer" class="hidden fixed inset-0 z-50 bg-ink/75 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative">
        <button type="button" onclick="document.getElementById('app-drawer').classList.add('hidden');document.getElementById('app-drawer').classList.remove('flex')" class="absolute top-4 right-4 text-muted hover:text-ink text-lg">✕</button>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">Interview Evaluation</span>
        <h3 id="ad-name" class="mt-1 font-display text-2xl font-bold"></h3>
        <form id="ad-form" method="POST" class="mt-5 space-y-3">
            @csrf @method('PATCH')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Score (1–5)</label>
                    <input id="ad-score" type="number" min="1" max="5" name="interview_score" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Interview Slot</label>
                    <input id="ad-at" type="datetime-local" name="interview_at" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
                </div>
            </div>
            <div>
                <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Interviewer Notes</label>
                <textarea id="ad-notes" name="interviewer_notes" rows="4" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            </div>
            <button type="submit" class="w-full rounded-full bg-ink text-paper py-3 font-mono-tech text-xs font-semibold uppercase hover:bg-crimson transition cursor-pointer">Save Evaluation</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('hidden'); el.classList.add('flex');
}
function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.add('hidden'); el.classList.remove('flex');
}
function openEvalModal(ev) {
    document.getElementById('ev-title').textContent = ev ? 'Edit Evaluation' : 'New Evaluation';
    document.getElementById('ev-form').action = ev ? '/admin/ai-evaluations/' + ev.id : '/admin/ai-evaluations';
    document.getElementById('ev-method').value = ev ? 'PUT' : 'POST';
    document.getElementById('ev-name').value = ev?.name || '';
    document.getElementById('ev-email').value = ev?.email || '';
    document.getElementById('ev-desig').value = ev?.designation || '';
    document.getElementById('ev-exp').value = ev?.experience_years || '';
    document.getElementById('ev-score').value = ev?.ai_score ?? 75;
    document.getElementById('ev-utr').value = ev?.utr_number || '';
    document.getElementById('ev-pay').value = ev?.payment_status || 'pending';
    document.getElementById('ev-sum').value = ev?.suitability_summary || '';
    openModal('eval-modal');
}
function openBuilderModal(b) {
    document.getElementById('bd-title').textContent = b ? 'Edit Builder Record' : 'New Builder Record';
    document.getElementById('bd-form').action = b ? '/admin/ai-builders/' + b.id : '/admin/ai-builders';
    document.getElementById('bd-method').value = b ? 'PUT' : 'POST';
    document.getElementById('bd-name').value = b?.name || '';
    document.getElementById('bd-email').value = b?.email || '';
    document.getElementById('bd-role').value = b?.target_role || '';
    document.getElementById('bd-utr').value = b?.utr_number || '';
    document.getElementById('bd-pay').value = b?.payment_status || 'pending';
    document.getElementById('bd-status').value = b?.status || 'draft';
    document.getElementById('bd-notes').value = b?.notes || '';
    openModal('builder-modal');
}
function openChatModal(log) {
    document.getElementById('ch-title').textContent = log ? 'Edit Chat Log' : 'New Q&A Log';
    document.getElementById('ch-form').action = log ? '/admin/chat-logs/' + log.id : '/admin/chat-logs';
    document.getElementById('ch-method').value = log ? 'PUT' : 'POST';
    document.getElementById('ch-topic').value = log?.topic || 'general';
    document.getElementById('ch-msg').value = log?.user_message || '';
    document.getElementById('ch-reply').value = log?.bot_reply || '';
    openModal('chat-modal');
}
function openSubModal(sub) {
    document.getElementById('sb-title').textContent = sub ? 'Edit Subscriber' : 'Add Subscriber';
    document.getElementById('sb-form').action = sub ? '/admin/subscribers/' + sub.id : '/admin/subscribers';
    document.getElementById('sb-method').value = sub ? 'PUT' : 'POST';
    document.getElementById('sb-email').value = sub?.email || '';
    document.getElementById('sb-source').value = sub?.source || 'admin';
    openModal('sub-modal');
}
function openLeadDrawer(inq) {
    document.getElementById('ld-name').textContent = inq.name + (inq.company ? ' — ' + inq.company : '');
    document.getElementById('ld-msg').textContent = inq.message || 'No message provided.';
    document.getElementById('ld-status').value = inq.status || 'new';
    document.getElementById('ld-val').value = inq.estimated_value || '';
    document.getElementById('ld-owner').value = inq.assigned_to || '';
    document.getElementById('ld-date').value = (inq.follow_up_date || '').slice(0, 10);
    document.getElementById('ld-notes').value = inq.internal_notes || '';
    document.getElementById('ld-form').action = '/admin/inquiries/' + inq.id + '/meta';
    document.getElementById('ld-delete').action = '/admin/inquiries/' + inq.id;
    const d = document.getElementById('lead-drawer');
    d.classList.remove('hidden'); d.classList.add('flex');
}
function openAppDrawer(app) {
    document.getElementById('ad-name').textContent = app.name + ' · ' + app.role;
    document.getElementById('ad-score').value = app.interview_score || '';
    document.getElementById('ad-notes').value = app.interviewer_notes || '';
    document.getElementById('ad-form').action = '/admin/applications/' + app.id + '/meta';
    const d = document.getElementById('app-drawer');
    d.classList.remove('hidden'); d.classList.add('flex');
}

@if($tab === 'overview')
const palette = ['#d90416', '#0a0a0b', '#52525b', '#a80311', '#d4d4d8', '#71717a'];
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: @json($statusBreakdown->keys()->map(fn($k)=>strtoupper($k))->values()),
        datasets: [{ data: @json($statusBreakdown->values()), backgroundColor: palette, borderWidth: 0 }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { font: { size: 10 } } } } }
});
new Chart(document.getElementById('chartSource'), {
    type: 'bar',
    data: {
        labels: @json($sourceBreakdown->keys()->values()),
        datasets: [{ label: 'Leads', data: @json($sourceBreakdown->values()), backgroundColor: '#0a0a0b' }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
new Chart(document.getElementById('chartTopics'), {
    type: 'bar',
    data: {
        labels: @json($topicBreakdown->keys()->values()),
        datasets: [{ label: 'Chats', data: @json($topicBreakdown->values()), backgroundColor: '#d90416' }]
    },
    options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
@endif
</script>
@endpush
