@extends('admin.layouts.app')

@section('title', 'Gallery Manager')
@section('page_title', 'Gallery & Showcase Manager')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-slate-600">Upload, categorize, and reorder photos shown on the Gallery page and Home showcase.</p>
        <a href="{{ route('admin.gallery.create') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm shrink-0">
            + Upload Gallery Image
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($items as $item)
            <div style="--stagger: {{ $loop->index }};" class="animate-enter admin-card-interactive admin-surface rounded-3xl bg-white border border-slate-200 overflow-hidden shadow-xs flex flex-col">
                <div class="h-48 bg-slate-900 relative overflow-hidden">
                    <img src="{{ \App\Models\SiteSetting::mediaUrl($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" class="w-full h-full object-cover">
                    <div class="absolute top-3 left-3 flex gap-1.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-950/75 text-white backdrop-blur-xs">{{ $item->category }}</span>
                        @if($item->is_featured)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-cyan-500 text-slate-950">Featured</span>
                        @endif
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-slate-900 text-sm">{{ $item->title }}</h3>
                            <span class="text-xs font-semibold {{ $item->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                                {{ $item->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $item->caption }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-400">Order #{{ $item->sort_order }}</span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.gallery.edit', $item) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100">Edit</a>
                            <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this gallery item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 text-xs font-semibold cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white border border-slate-200 p-12 text-center text-sm text-slate-500">
                No gallery items yet.
            </div>
        @endforelse
    </div>
@endsection
