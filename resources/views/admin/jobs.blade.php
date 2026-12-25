@extends('admin.layout')

@section('title', 'Job Openings Manager — Daxton ITSS')

@section('content')
<div class="pb-6 border-b border-ink/15 flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">Dynamic Careers · Live on /careers</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Job Openings Manager</h1>
    </div>
    <a href="{{ route('careers') }}" target="_blank" class="rounded-full border border-ink/25 bg-white px-4 py-2 font-mono-tech text-[10px] uppercase hover:border-ink">View Public /careers ↗</a>
</div>

<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.jobs.store') }}" method="POST" class="lg:col-span-5 bg-white border border-ink/15 p-6 space-y-3">
        @csrf
        <h2 class="font-display text-lg font-bold">Post New Opening</h2>
        <input type="text" name="title" required placeholder="Job Title (e.g. Meta Ads Specialist)" class="w-full border border-ink/25 bg-paper px-3 py-2.5 text-xs">
        <div class="grid grid-cols-2 gap-2.5">
            <input type="text" name="team" value="Product Engineering" required placeholder="Department" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
            <input type="text" name="type" value="Full-Time" required placeholder="Full-Time / Internship" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <input type="text" name="location" value="Pune / Satara / Hybrid" required class="border border-ink/25 bg-paper px-3 py-2 text-xs">
            <input type="text" name="experience" placeholder="Exp (e.g. 2–4 yrs)" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
        </div>
        <textarea name="summary" rows="4" required placeholder="Short role description..." class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs"></textarea>
        <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase hover:bg-ink transition cursor-pointer">Publish Role</button>
    </form>

    <div class="lg:col-span-7 bg-white border border-ink/15 divide-y divide-ink/10">
        @foreach($jobs as $job)
            <div class="p-5 flex flex-wrap items-start justify-between gap-4 text-xs">
                <div class="max-w-lg">
                    <div class="flex items-center gap-2 font-mono-tech text-[9px] uppercase">
                        <span class="rounded-full px-2 py-0.5 {{ $job->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone text-muted' }}">{{ $job->is_active ? 'Live' : 'Paused' }}</span>
                        <span class="text-crimson">{{ $job->team }}</span> · <span class="text-muted">{{ $job->location }}</span>
                    </div>
                    <h3 class="mt-1.5 font-display text-lg font-bold">{{ $job->title }}</h3>
                    <p class="mt-1 text-muted">{{ $job->summary }}</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick='openJobEdit(@json($job))' class="rounded-full bg-ink text-paper px-3 py-1 font-mono-tech text-[10px] uppercase cursor-pointer">Edit</button>
                    <form action="{{ route('admin.jobs.toggle', $job) }}" method="POST">@csrf @method('PATCH')<button class="rounded-full border border-ink/25 px-3 py-1 font-mono-tech text-[10px] uppercase cursor-pointer">{{ $job->is_active ? 'Pause' : 'Activate' }}</button></form>
                    <form action="{{ route('admin.jobs.delete', $job) }}" method="POST" onsubmit="return confirm('Remove role?')">@csrf @method('DELETE')<button class="text-crimson font-mono-tech text-[10px] uppercase cursor-pointer">Del</button></form>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Edit Job Modal --}}
<div id="job-edit-modal" class="hidden fixed inset-0 z-50 bg-ink/75 items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative">
        <button type="button" onclick="this.parentElement.parentElement.classList.add('hidden');this.parentElement.parentElement.classList.remove('flex')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <h3 class="font-display text-2xl font-bold mb-4">Edit Job Opening</h3>
        <form id="je-form" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <input id="je-title" name="title" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <div class="grid grid-cols-2 gap-2.5"><input id="je-team" name="team" required class="border border-ink/25 bg-white px-3 py-2 text-xs"><input id="je-type" name="type" required class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <div class="grid grid-cols-2 gap-2.5"><input id="je-loc" name="location" required class="border border-ink/25 bg-white px-3 py-2 text-xs"><input id="je-exp" name="experience" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <textarea id="je-sum" name="summary" rows="3" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <label class="flex items-center gap-2 text-xs"><input id="je-act" type="checkbox" name="is_active" value="1" class="accent-crimson"> Active on /careers</label>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase cursor-pointer">Update Job</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openJobEdit(j){
    document.getElementById('je-form').action='/admin/jobs/'+j.id;
    document.getElementById('je-title').value=j.title||'';
    document.getElementById('je-team').value=j.team||'';
    document.getElementById('je-type').value=j.type||'';
    document.getElementById('je-loc').value=j.location||'';
    document.getElementById('je-exp').value=j.experience||'';
    document.getElementById('je-sum').value=j.summary||'';
    document.getElementById('je-act').checked=!!j.is_active;
    const m=document.getElementById('job-edit-modal');m.classList.remove('hidden');m.classList.add('flex');
}
</script>
@endpush
