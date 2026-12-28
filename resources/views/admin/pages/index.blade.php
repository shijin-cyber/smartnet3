@extends('admin.layouts.app')

@section('title', 'Pages & Images CMS')
@section('page_title', 'Frontend Pages & Section Images')

@section('content')
    <div class="mb-6 rounded-2xl bg-indigo-50 border border-indigo-100 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-indigo-950">All 5 Core Website Pages Are Editable</h2>
            <p class="text-xs text-indigo-800/80 mt-0.5">Edit hero banners, section text, stats, mission/vision, SEO metadata, and upload custom images for every page.</p>
        </div>
        <a href="{{ route('admin.services.index') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 transition shrink-0">
            Manage Individual Service Views →
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($pages as $page)
            @php
                $publicUrl = match($page->slug) {
                    'home' => route('home'),
                    'about' => route('about'),
                    'services' => route('services'),
                    'gallery' => route('gallery'),
                    'contact' => route('contact'),
                    default => route('home'),
                };
            @endphp
            <div style="--stagger: {{ $loop->index }};" class="animate-enter admin-card-interactive admin-surface rounded-3xl bg-white border border-slate-200 overflow-hidden shadow-xs flex flex-col">
                <div class="h-40 bg-slate-900 relative overflow-hidden">
                    @if($page->hero_image)
                        <img src="{{ \App\Models\SiteSetting::mediaUrl($page->hero_image) }}" alt="{{ $page->title }}" class="w-full h-full object-cover opacity-85">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-3 left-4 right-4 flex items-end justify-between">
                        <div>
                            <span class="px-2 py-0.5 rounded-md bg-white/15 backdrop-blur-xs text-[10px] font-bold uppercase tracking-wider text-cyan-300">/{{ $page->slug === 'home' ? '' : $page->slug }}</span>
                            <h3 class="text-lg font-extrabold text-white mt-1">{{ $page->title }} Page</h3>
                        </div>
                    </div>
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold text-slate-700 line-clamp-2">{{ $page->hero_title }}</p>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $page->hero_subtitle }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <a href="{{ $publicUrl }}" target="_blank" class="text-xs font-semibold text-slate-500 hover:text-indigo-600">Preview Page ↗</a>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-xs font-bold transition">
                            Edit Content & Images
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
