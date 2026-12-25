@extends('admin.layout')

@section('title', 'Team & RBAC — Daxton ITSS')

@section('content')
<div class="pb-6 border-b border-ink/15">
    <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">Role-Based Access Control</span>
    <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Team &amp; Staff Accounts</h1>
</div>

<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.team.store') }}" method="POST" class="lg:col-span-4 bg-white border border-ink/15 p-6 space-y-3 h-fit">
        @csrf
        <h2 class="font-display text-lg font-bold">Add Team Member</h2>
        <input type="text" name="name" required placeholder="Full Name" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
        <input type="email" name="email" required placeholder="work@daxtonitss.com" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
        <select name="role" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
            <option value="super_admin">Super Admin</option>
            <option value="sales">Sales</option>
            <option value="hr">HR</option>
            <option value="marketing">Marketing Agency</option>
        </select>
        <input type="password" name="password" required placeholder="Initial Password (min 6)" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
        <button type="submit" class="w-full rounded-full bg-crimson text-white py-2.5 font-mono-tech text-xs font-semibold uppercase hover:bg-ink transition cursor-pointer">Create Account</button>
    </form>

    <div class="lg:col-span-8 bg-white border border-ink/15 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-stone border-b border-ink/15 font-mono-tech text-[10px] uppercase text-muted"><tr><th class="px-5 py-3">Member</th><th class="px-5 py-3">Role</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-ink/10">
                @foreach($users as $u)
                    <tr>
                        <td class="px-5 py-3.5"><div class="font-semibold">{{ $u->name }}</div><div class="text-muted text-[11px]">{{ $u->email }}</div></td>
                        <td class="px-5 py-3.5"><span class="bg-stone px-2.5 py-0.5 font-mono-tech text-[10px] uppercase font-semibold">{{ str_replace('_', ' ', $u->role) }}</span></td>
                        <td class="px-5 py-3.5"><span class="rounded-full px-2 py-0.5 font-mono-tech text-[9px] uppercase {{ $u->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">{{ $u->is_active ? 'Active' : 'Disabled' }}</span></td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <button type="button" onclick='openTeamEdit(@json($u))' class="rounded-full border border-ink/25 px-2.5 py-1 font-mono-tech text-[9px] uppercase cursor-pointer">Edit</button>
                            @if($u->id !== auth()->id())
                                <form action="{{ route('admin.team.toggle', $u) }}" method="POST" class="inline">@csrf @method('PATCH')<button class="font-mono-tech text-[9px] uppercase hover:text-crimson cursor-pointer">{{ $u->is_active ? 'Disable' : 'Enable' }}</button></form>
                                <form action="{{ route('admin.team.delete', $u) }}" method="POST" class="inline" onsubmit="return confirm('Delete account?')">@csrf @method('DELETE')<button class="font-mono-tech text-[9px] uppercase text-crimson cursor-pointer">Del</button></form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Edit Team Modal --}}
<div id="tm-edit-modal" class="hidden fixed inset-0 z-50 bg-ink/75 items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-md w-full p-6 relative">
        <button type="button" onclick="this.parentElement.parentElement.classList.add('hidden');this.parentElement.parentElement.classList.remove('flex')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <h3 class="font-display text-xl font-bold mb-3">Edit Team Member</h3>
        <form id="tm-form" method="POST" class="space-y-2.5">
            @csrf @method('PUT')
            <input id="tm-name" name="name" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <input id="tm-email" name="email" type="email" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <select id="tm-role" name="role" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"><option value="super_admin">Super Admin</option><option value="sales">Sales</option><option value="hr">HR</option><option value="marketing">Marketing Agency</option></select>
            <input name="new_password" type="password" placeholder="Optional new password" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-2.5 font-mono-tech text-[10px] uppercase cursor-pointer">Update Account</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openTeamEdit(u){
    document.getElementById('tm-form').action='/admin/team/'+u.id;
    document.getElementById('tm-name').value=u.name||'';
    document.getElementById('tm-email').value=u.email||'';
    document.getElementById('tm-role').value=u.role||'sales';
    const m=document.getElementById('tm-edit-modal');m.classList.remove('hidden');m.classList.add('flex');
}
</script>
@endpush
