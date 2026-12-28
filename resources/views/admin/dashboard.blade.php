@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Executive Command Center')

@section('content')
    <!-- Hero Bento Card -->
    <div style="--stagger: 0;" class="animate-enter admin-hero-card rounded-3xl text-white p-7 sm:p-9 mb-8 shadow-xl border border-white/10 relative overflow-hidden">
        <div class="pointer-events-none absolute -right-12 -top-16 w-72 h-72 rounded-full bg-sky-400/20 blur-3xl animate-float-orb"></div>
        <div class="pointer-events-none absolute -left-12 -bottom-20 w-72 h-72 rounded-full bg-indigo-500/20 blur-3xl animate-float-orb" style="animation-delay: -3.5s;"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-sky-200 text-[11px] font-bold tracking-wide uppercase backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>Laravel 12 Live CMS Studio</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-[-0.02em] leading-snug">
                    Manage Every Section of {{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}
                </h2>
                <p class="text-sm sm:text-[15px] text-slate-200/85 max-w-2xl leading-relaxed">
                    Control your header, footer, brand logos, color palettes, all 5 core website pages, individual dynamic service views, gallery assets, and client inquiries from one unified workspace.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white text-slate-950 font-bold text-sm shadow-lg hover:scale-[1.02] hover:bg-sky-50 transition">
                    <span>+ New Service Page</span>
                </a>
                <a href="{{ route('admin.settings.index', 'brand') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/15 text-white font-semibold text-sm border border-white/20 backdrop-blur-md transition">
                    <span>Brand, Header & Footer</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Animated KPI Bento Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
        <!-- Card 1 -->
        <a href="{{ route('admin.services.index') }}" style="--stagger: 1;" class="animate-enter admin-card-interactive admin-surface rounded-3xl border p-6 shadow-xs block group">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Dynamic Services</span>
                <span class="w-10 h-10 rounded-2xl admin-accent-soft flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2 tabular-nums">
                <span class="text-3xl font-bold text-slate-900 tracking-tight" data-count-up="{{ $stats['services_active'] }}">{{ $stats['services_active'] }}</span>
                <span class="text-xs font-semibold text-slate-500">/ {{ $stats['services_total'] }} published</span>
            </div>
            <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">Dedicated <code class="text-[11px]">/services/{slug}</code></span>
                <svg class="w-14 h-5 text-sky-500" viewBox="0 0 64 24" fill="none"><path d="M2 20L16 14L28 16L44 7L62 3" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </a>

        <!-- Card 2 -->
        <a href="{{ route('admin.inquiries.index') }}" style="--stagger: 2;" class="animate-enter admin-card-interactive admin-surface rounded-3xl border p-6 shadow-xs block group">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">New Inquiries</span>
                <span class="w-10 h-10 rounded-2xl bg-cyan-500/12 text-cyan-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2 tabular-nums">
                <span class="text-3xl font-bold text-slate-900 tracking-tight" data-count-up="{{ $stats['inquiries_new'] }}">{{ $stats['inquiries_new'] }}</span>
                <span class="text-xs font-semibold text-cyan-600">unread leads</span>
            </div>
            <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">{{ $stats['inquiries_total'] }} total received</span>
                <svg class="w-14 h-5 text-cyan-500" viewBox="0 0 64 24" fill="none"><path d="M2 18L18 19L30 11L46 13L62 4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </a>

        <!-- Card 3 -->
        <a href="{{ route('admin.gallery.index') }}" style="--stagger: 3;" class="animate-enter admin-card-interactive admin-surface rounded-3xl border p-6 shadow-xs block group">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Gallery Assets</span>
                <span class="w-10 h-10 rounded-2xl bg-emerald-500/12 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2 tabular-nums">
                <span class="text-3xl font-bold text-slate-900 tracking-tight" data-count-up="{{ $stats['gallery_total'] }}">{{ $stats['gallery_total'] }}</span>
                <span class="text-xs font-semibold text-emerald-600">live photos</span>
            </div>
            <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">Portfolio showcases</span>
                <svg class="w-14 h-5 text-emerald-500" viewBox="0 0 64 24" fill="none"><path d="M2 19L15 15L32 14L47 9L62 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </a>

        <!-- Card 4 -->
        <a href="{{ route('admin.pages.index') }}" style="--stagger: 4;" class="animate-enter admin-card-interactive admin-surface rounded-3xl border p-6 shadow-xs block group">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pages & Menus</span>
                <span class="w-10 h-10 rounded-2xl bg-violet-500/12 text-violet-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2 tabular-nums">
                <span class="text-3xl font-bold text-slate-900 tracking-tight" data-count-up="{{ $stats['pages_total'] }}">{{ $stats['pages_total'] }}</span>
                <span class="text-xs font-semibold text-violet-600">CMS pages</span>
            </div>
            <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">{{ $stats['nav_links'] }} active nav links</span>
                <svg class="w-14 h-5 text-violet-500" viewBox="0 0 64 24" fill="none"><path d="M2 16L18 12L34 15L48 8L62 5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </a>
    </div>

    <!-- Bento Grid Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- CMS Studio Bento Shortcuts -->
        <div style="--stagger: 5;" class="animate-enter lg:col-span-5 admin-surface rounded-3xl border p-6 sm:p-7 shadow-xs">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-bold text-slate-900">CMS Studio Cards</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Jump straight to any customization module</p>
                </div>
                <span class="px-2.5 py-1 rounded-full admin-accent-soft text-[11px] font-bold">Instant Sync</span>
            </div>

            <div class="space-y-3">
                @foreach([
                    ['Pages & Section Images', 'Edit Home, About, Services, Gallery, Contact', route('admin.pages.index'), 'from-sky-500 to-blue-600'],
                    ['Services & Individual Views', 'Custom layouts, features, FAQs & heroes', route('admin.services.index'), 'from-indigo-500 to-cyan-500'],
                    ['Header & Footer Menus', 'Manage navbar & footer link items', route('admin.navigation.index'), 'from-teal-500 to-emerald-600'],
                    ['Header Bar & CTA Button', 'Logo, announcement strip, phone & sticky nav', route('admin.settings.index', 'header'), 'from-blue-600 to-indigo-600'],
                    ['Footer, Socials & Copyright', 'Pre-footer CTA banner, bio & social icons', route('admin.settings.index', 'footer'), 'from-violet-500 to-fuchsia-600'],
                ] as [$title, $sub, $url, $grad])
                    <a href="{{ $url }}" class="admin-surface-soft group flex items-center justify-between gap-3.5 p-4 rounded-2xl border hover:border-sky-400/60 hover:-translate-y-0.5 hover:shadow-md transition-all">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <span class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $grad }} text-white flex items-center justify-center font-bold text-xs shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                                →
                            </span>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-slate-900 truncate">{{ $title }}</div>
                                <div class="text-xs text-slate-500 truncate mt-0.5">{{ $sub }}</div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Right Column: Recent Inquiries & Active Services -->
        <div class="lg:col-span-7 space-y-6">
            <div style="--stagger: 6;" class="animate-enter admin-surface rounded-3xl border p-6 sm:p-7 shadow-xs">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Recent Client Inquiries</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Incoming leads from Contact & Service pages</p>
                    </div>
                    <a href="{{ route('admin.inquiries.index') }}" class="px-3.5 py-1.5 rounded-xl admin-accent-soft text-xs font-bold hover:opacity-85 transition">View all →</a>
                </div>

                @if($recentInquiries->isEmpty())
                    <div class="py-10 text-center text-sm text-slate-500">No inquiries yet.</div>
                @else
                    <div class="space-y-3">
                        @foreach($recentInquiries as $inquiry)
                            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="admin-surface-soft flex items-start justify-between gap-4 p-4 rounded-2xl border hover:border-sky-400/50 transition">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        @if($inquiry->status === 'new')
                                            <span class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse shrink-0"></span>
                                        @endif
                                        <span class="font-bold text-sm text-slate-900">{{ $inquiry->name }}</span>
                                        @if($inquiry->company)
                                            <span class="text-xs text-slate-500 truncate">• {{ $inquiry->company }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs font-semibold text-slate-700 mt-1 truncate">{{ $inquiry->subject ?: ($inquiry->service?->title ?? 'General Inquiry') }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $inquiry->message }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                        {{ $inquiry->status === 'new' ? 'bg-cyan-100 text-cyan-800' : ($inquiry->status === 'replied' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700') }}">
                                        {{ $inquiry->status }}
                                    </span>
                                    <div class="text-[11px] text-slate-400 mt-1.5">{{ $inquiry->created_at->diffForHumans() }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div style="--stagger: 7;" class="animate-enter admin-surface rounded-3xl border p-6 sm:p-7 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900">Live Dynamic Service Views</h3>
                    <a href="{{ route('admin.services.index') }}" class="text-xs font-bold text-sky-600 hover:underline">Manage all →</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @foreach($recentServices as $svc)
                        <div class="admin-surface-soft flex items-center justify-between gap-3 p-3.5 rounded-2xl border">
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-900 truncate">{{ $svc->title }}</div>
                                <div class="text-[11px] font-mono text-slate-400 truncate mt-0.5">/services/{{ $svc->slug }}</div>
                            </div>
                            <a href="{{ route('admin.services.edit', $svc) }}" class="px-3 py-1.5 rounded-lg admin-accent-soft text-[11px] font-bold hover:opacity-85 shrink-0">Edit</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
