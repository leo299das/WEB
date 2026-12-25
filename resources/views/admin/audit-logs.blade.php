@extends('admin.layout')

@section('title', 'Audit Logs — Daxton ITSS')

@section('content')
<div class="pb-6 border-b border-ink/15 flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">Security &amp; Accountability</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">System Audit Logs</h1>
    </div>
    <form action="{{ route('admin.audit-logs.clear') }}" method="POST" onsubmit="return confirm('Clear all audit log entries?')">@csrf @method('DELETE')<button class="rounded-full border border-crimson/40 text-crimson px-4 py-2 font-mono-tech text-[10px] uppercase hover:bg-crimson hover:text-white transition cursor-pointer">Clear All Logs</button></form>
</div>

<div class="mt-6 bg-white border border-ink/15 overflow-x-auto">
    <table class="w-full text-left text-xs min-w-[740px]">
        <thead class="bg-stone border-b border-ink/15 font-mono-tech text-[10px] uppercase text-muted"><tr><th class="px-4 py-3">Timestamp</th><th class="px-4 py-3">Actor</th><th class="px-4 py-3">Action</th><th class="px-4 py-3">Details</th><th class="px-4 py-3">IP</th><th class="px-4 py-3 text-right">Del</th></tr></thead>
        <tbody class="divide-y divide-ink/10">
            @foreach($logs as $log)
                <tr>
                    <td class="px-4 py-3 font-mono-tech text-[10px] text-muted whitespace-nowrap">{{ $log->created_at?->format('M d, H:i') }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $log->actor_name }}</td>
                    <td class="px-4 py-3"><span class="bg-stone px-2 py-0.5 font-mono-tech text-[9px] uppercase text-crimson">{{ $log->action }}</span></td>
                    <td class="px-4 py-3 text-muted">{{ $log->details ?: ($log->target_type . ' #' . $log->target_id) }}</td>
                    <td class="px-4 py-3 font-mono-tech text-[10px] text-muted">{{ $log->ip_address }}</td>
                    <td class="px-4 py-3 text-right"><form action="{{ route('admin.audit-logs.delete', $log) }}" method="POST">@csrf @method('DELETE')<button class="text-crimson font-mono-tech text-[9px] uppercase cursor-pointer">Del</button></form></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
