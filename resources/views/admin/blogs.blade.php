@extends('admin.layout')

@section('title', 'Write & Manage Blogs — Daxton ITSS Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-ink/15">
    <div>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">Content Management · MySQL</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Write &amp; Manage Blogs</h1>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="rounded-full border border-ink/25 bg-white px-4 py-2 font-mono-tech text-[10px] uppercase hover:border-ink transition">← Back to Portal</a>
</div>

<div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
    {{-- Create Post Form --}}
    <div class="lg:col-span-5">
        <form action="{{ route('admin.blogs.store') }}" method="POST" class="bg-white border border-ink/15 p-6 sm:p-7 space-y-4">
            @csrf
            <h2 class="font-display text-xl font-bold">Publish New Article</h2>
            <div>
                <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Headline *</label>
                <input type="text" name="title" required class="w-full border border-ink/25 bg-paper px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none" placeholder="e.g. Zero-Trust Blueprint for BPO Floors">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Category *</label>
                    <input type="text" name="category" value="Enterprise AI" required class="w-full border border-ink/25 bg-paper px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Status</label>
                    <select name="status" class="w-full border border-ink/25 bg-paper px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Cover Image Path</label>
                <select name="cover_image" class="w-full border border-ink/25 bg-paper px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none">
                    <option value="/images/ai-hardware-macro.jpg">AI Hardware Macro</option>
                    <option value="/images/editorial-workstation.jpg">Editorial Workstation</option>
                    <option value="/images/cx-command-center.jpg">CX Command Center</option>
                    <option value="/images/datacenter-corridor.jpg">Data Center Corridor</option>
                    <option value="/images/team-studio.jpg">Team Studio</option>
                </select>
            </div>
            <div>
                <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Short Excerpt</label>
                <textarea name="excerpt" rows="2" class="w-full border border-ink/25 bg-paper px-3.5 py-2 text-sm focus:border-crimson focus:outline-none" placeholder="One-sentence summary..."></textarea>
            </div>
            <div>
                <label class="block font-mono-tech text-[10px] uppercase text-muted mb-1">Article Body *</label>
                <textarea name="content" rows="6" required class="w-full border border-ink/25 bg-paper px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none" placeholder="Write the full article content..."></textarea>
            </div>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase tracking-wider hover:bg-ink transition cursor-pointer">Save Blog Post to MySQL</button>
        </form>
    </div>

    {{-- Articles List --}}
    <div class="lg:col-span-7 space-y-4">
        @forelse($blogs as $blog)
            <article class="bg-white border border-ink/15 p-6 flex flex-col sm:flex-row gap-5">
                @if($blog->cover_image)
                    <img src="{{ asset($blog->cover_image) }}" alt="" class="w-full sm:w-36 h-28 object-cover shrink-0 bg-stone">
                @endif
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 font-mono-tech text-[10px] uppercase">
                        <span class="px-2 py-0.5 rounded-full {{ $blog->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-stone text-muted' }}">{{ $blog->status }}</span>
                        <span class="text-crimson font-semibold">{{ $blog->category }}</span>
                        <span class="text-muted">· {{ $blog->created_at?->format('M d, Y') }}</span>
                    </div>
                    <h3 class="mt-2 font-display text-xl font-bold leading-snug">{{ $blog->title }}</h3>
                    <p class="mt-1.5 text-xs text-muted line-clamp-2">{{ $blog->excerpt ?: $blog->content }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <button type="button" onclick='openBlogEdit(@json($blog))' class="rounded-full bg-ink text-paper px-3 py-1 font-mono-tech text-[10px] uppercase hover:bg-crimson transition cursor-pointer">Edit</button>
                        <form action="{{ route('admin.blogs.toggle', $blog) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="rounded-full border border-ink/25 px-3 py-1 font-mono-tech text-[10px] uppercase hover:bg-ink hover:text-white transition cursor-pointer">
                                {{ $blog->status === 'published' ? 'Move to Draft' : 'Publish Live' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.blogs.delete', $blog) }}" method="POST" onsubmit="return confirm('Delete this blog post?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-full border border-crimson/30 text-crimson px-3 py-1 font-mono-tech text-[10px] uppercase hover:bg-crimson hover:text-white transition cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="bg-white border border-ink/15 p-10 text-center text-muted text-sm">No blog posts yet.</div>
        @endforelse
    </div>
</div>

{{-- Edit Blog Modal --}}
<div id="blog-edit-modal" class="hidden fixed inset-0 z-50 bg-ink/75 items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative max-h-[90svh] overflow-y-auto">
        <button type="button" onclick="this.parentElement.parentElement.classList.add('hidden');this.parentElement.parentElement.classList.remove('flex')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <h3 class="font-display text-2xl font-bold mb-4">Edit Blog Article</h3>
        <form id="be-form" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <input id="be-title" name="title" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <div class="grid grid-cols-2 gap-2.5">
                <input id="be-cat" name="category" required class="border border-ink/25 bg-white px-3 py-2 text-xs">
                <select id="be-status" name="status" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option value="published">Published</option><option value="draft">Draft</option></select>
            </div>
            <input id="be-img" name="cover_image" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs" placeholder="/images/...">
            <textarea id="be-exc" name="excerpt" rows="2" class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <textarea id="be-body" name="content" rows="5" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs"></textarea>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase cursor-pointer">Update Blog</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openBlogEdit(b){
    document.getElementById('be-form').action='/admin/blogs/'+b.id;
    document.getElementById('be-title').value=b.title||'';
    document.getElementById('be-cat').value=b.category||'';
    document.getElementById('be-status').value=b.status||'published';
    document.getElementById('be-img').value=b.cover_image||'';
    document.getElementById('be-exc').value=b.excerpt||'';
    document.getElementById('be-body').value=b.content||'';
    const m=document.getElementById('blog-edit-modal');m.classList.remove('hidden');m.classList.add('flex');
}
</script>
@endpush
