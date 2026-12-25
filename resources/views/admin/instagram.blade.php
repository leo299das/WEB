@extends('admin.layout')

@section('title', 'Instagram Gallery Manager — Daxton ITSS')

@section('content')
<div class="pb-6 border-b border-ink/15 flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">@daxtonitss · Live Homepage Gallery</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Instagram Gallery Manager</h1>
    </div>
    <a href="{{ route('home') }}#instagram" target="_blank" class="rounded-full border border-ink/25 bg-white px-4 py-2 font-mono-tech text-[10px] uppercase hover:border-ink">Preview on Site ↗</a>
</div>

<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.instagram.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-4 bg-white border border-ink/15 p-6 space-y-3">
        @csrf
        <h2 class="font-display text-lg font-bold">Add Gallery Frame</h2>
        <div>
            <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Upload Photo (optional)</label>
            <input type="file" name="image_file" accept="image/*" class="w-full text-xs">
        </div>
        <div>
            <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Or Choose Existing Studio Image</label>
            <select name="image_path" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
                <option value="/images/team-studio.jpg">Team Studio</option>
                <option value="/images/culture-whiteboard.jpg">Culture Whiteboard</option>
                <option value="/images/office-exterior.jpg">Office Exterior</option>
                <option value="/images/insta-desk-detail.jpg">Desk Flat-Lay</option>
                <option value="/images/hero-campus.jpg">HQ Atrium</option>
                <option value="/images/ai-hardware-macro.jpg">AI Hardware Macro</option>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <select name="category" class="border border-ink/25 bg-paper px-3 py-2 text-xs"><option>Inside Daxton</option><option>AI Lab</option><option>Products</option><option>Culture</option></select>
            <input type="text" name="tag" value="STUDIO" required placeholder="TAG" class="border border-ink/25 bg-paper px-3 py-2 text-xs uppercase">
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <input type="text" name="likes_label" placeholder="Likes (e.g. 520)" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
            <input type="text" name="posted_label" placeholder="Date (e.g. Today)" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
        </div>
        <textarea name="caption" rows="3" required placeholder="Caption..." class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs"></textarea>
        <input type="url" name="permalink" placeholder="https://www.instagram.com/daxtonitss" class="w-full border border-ink/25 bg-paper px-3 py-2 text-xs">
        <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase hover:bg-ink transition cursor-pointer">Add to Gallery</button>
    </form>

    <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-3 gap-4">
        @foreach($posts as $post)
            <div class="bg-white border border-ink/15 overflow-hidden flex flex-col">
                <img src="{{ asset($post->image_path) }}" alt="" class="aspect-[4/5] w-full object-cover {{ $post->is_visible ? '' : 'opacity-40 grayscale' }}">
                <div class="p-3 flex-1 flex flex-col justify-between gap-2 text-xs">
                    <div>
                        <div class="font-mono-tech text-[9px] uppercase text-crimson">{{ $post->tag }} · {{ $post->category }}</div>
                        <p class="mt-1 line-clamp-2 text-[11px] text-muted">{{ $post->caption }}</p>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-ink/10 gap-1">
                        <button type="button" onclick='openIgEdit(@json($post))' class="font-mono-tech text-[9px] uppercase font-semibold hover:text-crimson cursor-pointer">Edit</button>
                        <form action="{{ route('admin.instagram.toggle', $post) }}" method="POST">@csrf @method('PATCH')<button class="font-mono-tech text-[9px] uppercase hover:text-crimson cursor-pointer">{{ $post->is_visible ? 'Hide' : 'Show' }}</button></form>
                        <form action="{{ route('admin.instagram.delete', $post) }}" method="POST" onsubmit="return confirm('Delete post?')">@csrf @method('DELETE')<button class="font-mono-tech text-[9px] uppercase text-crimson cursor-pointer">Del</button></form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Edit Instagram Modal --}}
<div id="ig-edit-modal" class="hidden fixed inset-0 z-50 bg-ink/75 items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-md w-full p-6 relative">
        <button type="button" onclick="this.parentElement.parentElement.classList.add('hidden');this.parentElement.parentElement.classList.remove('flex')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <h3 class="font-display text-xl font-bold mb-3">Edit Instagram Post</h3>
        <form id="ig-form" method="POST" enctype="multipart/form-data" class="space-y-2.5">
            @csrf @method('PUT')
            <input type="file" name="image_file" accept="image/*" class="w-full text-xs">
            <input id="ig-path" name="image_path" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <div class="grid grid-cols-2 gap-2"><input id="ig-cat" name="category" required class="border border-ink/25 bg-white px-3 py-2 text-xs"><input id="ig-tag" name="tag" required class="border border-ink/25 bg-white px-3 py-2 text-xs uppercase"></div>
            <div class="grid grid-cols-2 gap-2"><input id="ig-likes" name="likes_label" placeholder="Likes" class="border border-ink/25 bg-white px-3 py-2 text-xs"><input id="ig-date" name="posted_label" placeholder="Date" class="border border-ink/25 bg-white px-3 py-2 text-xs"></div>
            <textarea id="ig-cap" name="caption" rows="3" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <label class="flex items-center gap-2 text-xs"><input id="ig-vis" type="checkbox" name="is_visible" value="1" class="accent-crimson"> Visible on Homepage</label>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-2.5 font-mono-tech text-[10px] uppercase cursor-pointer">Update Frame</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openIgEdit(p){
    document.getElementById('ig-form').action='/admin/instagram/'+p.id;
    document.getElementById('ig-path').value=p.image_path||'';
    document.getElementById('ig-cat').value=p.category||'';
    document.getElementById('ig-tag').value=p.tag||'';
    document.getElementById('ig-likes').value=p.likes_label||'';
    document.getElementById('ig-date').value=p.posted_label||'';
    document.getElementById('ig-cap').value=p.caption||'';
    document.getElementById('ig-vis').checked=!!p.is_visible;
    const m=document.getElementById('ig-edit-modal');m.classList.remove('hidden');m.classList.add('flex');
}
</script>
@endpush
