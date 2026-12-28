<!DOCTYPE html>
<html lang="en" class="h-full" data-admin-theme="sapphire">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — {{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @if(!empty($siteSettings['site_favicon']))
        <link rel="icon" href="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_favicon']) }}">
    @endif
    <script>
        (function () {
            var saved = localStorage.getItem('adminColorTheme') || 'sapphire';
            document.documentElement.setAttribute('data-admin-theme', saved);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell h-full antialiased transition-colors duration-300">
<script>
    if (localStorage.getItem('adminSidebarCollapsed') === '1') {
        document.body.classList.add('sidebar-collapsed');
    }
</script>

<div class="min-h-screen flex relative">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity duration-300" onclick="toggleAdminSidebar(false)"></div>

    <!-- Floating Card-Based Sidebar Wrapper -->
    <div id="adminSidebarWrapper" class="fixed inset-y-0 left-0 z-50 w-[18.75rem] lg:p-3.5 transition-all duration-300 ease-out transform -translate-x-full lg:translate-x-0">
        <aside id="adminSidebar" class="admin-sidebar-shell h-full w-full lg:rounded-3xl text-slate-200 flex flex-col border border-white/10 shadow-[0_24px_60px_-15px_rgba(2,6,23,0.6)] relative overflow-hidden">
            <!-- Ambient Decorative Glows -->
            <div class="pointer-events-none absolute -top-20 -left-16 w-48 h-48 rounded-full bg-sky-400/15 blur-3xl animate-float-orb"></div>
            <div class="pointer-events-none absolute -bottom-20 -right-16 w-48 h-48 rounded-full bg-indigo-500/15 blur-3xl animate-float-orb" style="animation-delay: -4s;"></div>

            <!-- Brand Card Header -->
            <div class="relative z-10 px-4 pt-4 pb-3 shrink-0">
                <div class="rounded-2xl bg-white/[0.06] border border-white/[0.1] p-3 flex items-center justify-between gap-2 backdrop-blur-md">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                        @if(!empty($siteSettings['site_logo_dark']))
                            <span class="sidebar-brand-text inline-flex items-center rounded-xl bg-white px-2.5 py-1.5 shadow-sm">
                                <img src="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_logo_dark']) }}" alt="{{ $siteSettings['site_name'] ?? 'Smartnet' }}" class="h-6 w-auto shrink-0 object-contain">
                            </span>
                            <div class="w-9 h-9 rounded-xl admin-accent-btn items-center justify-center text-white font-extrabold text-sm hidden body-collapsed-logo">S</div>
                        @else
                            <div class="w-9 h-9 rounded-xl admin-accent-btn flex items-center justify-center text-white font-extrabold shadow-lg shrink-0">S</div>
                            <div class="sidebar-brand-text truncate">
                                <div class="text-sm font-extrabold text-white leading-tight truncate">{{ $siteSettings['site_name'] ?? 'Smartnet' }}</div>
                                <div class="text-[10px] text-sky-300 font-bold uppercase tracking-wider">CMS Studio</div>
                            </div>
                        @endif
                    </a>

                    <button type="button" onclick="toggleDesktopSidebar()" title="Collapse / Expand Sidebar" class="hidden lg:flex w-7 h-7 rounded-lg bg-white/[0.08] hover:bg-white/[0.16] text-slate-300 hover:text-white items-center justify-center transition cursor-pointer shrink-0">
                        <svg class="w-4 h-4 transition-transform duration-300" id="collapseIcon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg bg-white/5" onclick="toggleAdminSidebar(false)">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Quick Command Search Pill -->
                <button type="button" onclick="toggleCommandPalette(true)" class="mt-2.5 w-full rounded-xl bg-white/[0.05] hover:bg-white/[0.1] border border-white/[0.08] px-3 py-2 flex items-center justify-between text-xs text-slate-300 hover:text-white transition cursor-pointer">
                    <span class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-sky-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span class="sidebar-search-btn-text font-medium">Quick jump...</span>
                    </span>
                    <kbd class="sidebar-badge px-1.5 py-0.5 rounded-md bg-white/[0.09] text-[10px] font-bold text-slate-200 border border-white/10">⌘K</kbd>
                </button>
            </div>

            <!-- Card-Grouped Navigation -->
            <nav class="relative z-10 flex-1 overflow-y-auto admin-scroll px-3.5 py-2 space-y-3 text-[13px]">
                <!-- Card Group 1: Workspace -->
                <div class="sidebar-group-card rounded-2xl bg-white/[0.045] border border-white/[0.08] p-2 space-y-1 backdrop-blur-xs">
                    <p class="sidebar-section-title px-2.5 pt-1 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-300/65">Workspace</p>

                    @php $isDash = request()->routeIs('admin.dashboard'); @endphp
                    <a href="{{ route('admin.dashboard') }}" title="Dashboard" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isDash ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isDash ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-sky-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 12a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Dashboard</span>
                    </a>

                    @php $isInq = request()->routeIs('admin.inquiries.*'); @endphp
                    <a href="{{ route('admin.inquiries.index') }}" title="Client Inquiries" class="sidebar-nav-card flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl font-semibold {{ $isInq ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isInq ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-cyan-300' }}">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <span class="sidebar-label truncate">Inquiries</span>
                        </span>
                        @if(($unreadInquiriesCount ?? 0) > 0)
                            <span class="sidebar-badge px-2 py-0.5 text-[11px] font-bold rounded-full bg-cyan-400 text-slate-950 shadow-sm">{{ $unreadInquiriesCount }}</span>
                        @endif
                    </a>
                </div>

                <!-- Card Group 2: Content & Pages -->
                <div class="sidebar-group-card rounded-2xl bg-white/[0.045] border border-white/[0.08] p-2 space-y-1 backdrop-blur-xs">
                    <p class="sidebar-section-title px-2.5 pt-1 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-300/65">Content & Pages</p>

                    @php $isPages = request()->routeIs('admin.pages.*'); @endphp
                    <a href="{{ route('admin.pages.index') }}" title="Pages & Images" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isPages ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isPages ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-violet-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Pages & Images</span>
                    </a>

                    @php $isServices = request()->routeIs('admin.services.*'); @endphp
                    <a href="{{ route('admin.services.index') }}" title="Services & Views" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isServices ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isServices ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-emerald-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Services & Views</span>
                    </a>

                    @php $isGallery = request()->routeIs('admin.gallery.*'); @endphp
                    <a href="{{ route('admin.gallery.index') }}" title="Gallery Manager" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isGallery ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isGallery ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-pink-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Gallery Manager</span>
                    </a>

                    @php $isTeam = request()->routeIs('admin.team.*'); @endphp
                    <a href="{{ route('admin.team.index') }}" title="Team Members" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isTeam ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isTeam ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-amber-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Team Members</span>
                    </a>

                    @php $isTest = request()->routeIs('admin.testimonials.*'); @endphp
                    <a href="{{ route('admin.testimonials.index') }}" title="Testimonials" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isTest ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isTest ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-sky-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Testimonials</span>
                    </a>
                </div>

                <!-- Card Group 3: Global Appearance -->
                <div class="sidebar-group-card rounded-2xl bg-white/[0.045] border border-white/[0.08] p-2 space-y-1 backdrop-blur-xs">
                    <p class="sidebar-section-title px-2.5 pt-1 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-300/65">Layout & Brand</p>

                    @php $isNav = request()->routeIs('admin.navigation.*'); @endphp
                    <a href="{{ route('admin.navigation.index') }}" title="Header & Footer Menus" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isNav ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isNav ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-indigo-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Header & Footer Menus</span>
                    </a>

                    @php $isBrand = request()->routeIs('admin.settings.*') && request()->route('group', 'brand') === 'brand'; @endphp
                    <a href="{{ route('admin.settings.index', 'brand') }}" title="Brand & Settings" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isBrand ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isBrand ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-fuchsia-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Brand & Settings</span>
                    </a>

                    @php $isHeader = request()->routeIs('admin.settings.*') && request()->route('group') === 'header'; @endphp
                    <a href="{{ route('admin.settings.index', 'header') }}" title="Header Config" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isHeader ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isHeader ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-teal-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6z"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Header Config</span>
                    </a>

                    @php $isFooter = request()->routeIs('admin.settings.*') && request()->route('group') === 'footer'; @endphp
                    <a href="{{ route('admin.settings.index', 'footer') }}" title="Footer & Socials" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isFooter ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isFooter ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-rose-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 17a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1v-2zM4 7a1 1 0 011-1h14a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V7z"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Footer & Socials</span>
                    </a>

                    @php $isProfile = request()->routeIs('admin.profile.*'); @endphp
                    <a href="{{ route('admin.profile.edit') }}" title="Admin Account" class="sidebar-nav-card flex items-center gap-3 px-2.5 py-2 rounded-xl font-semibold {{ $isProfile ? 'sidebar-nav-card-active text-white' : 'text-slate-200/90 hover:bg-white/[0.08] hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isProfile ? 'bg-white/20 text-white' : 'bg-white/[0.07] text-slate-300' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <span class="sidebar-label truncate">Admin Account</span>
                    </a>
                </div>
            </nav>

            <!-- Bottom Live Website Card -->
            <div class="relative z-10 p-3.5 pt-2 shrink-0">
                <a href="{{ route('home') }}" target="_blank" class="w-full flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-2xl bg-white/[0.08] hover:bg-white/[0.15] text-white text-xs font-bold border border-white/15 backdrop-blur-md transition group">
                    <svg class="w-4 h-4 text-sky-300 group-hover:rotate-12 transition-transform shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span class="sidebar-label">View Live Website</span>
                </a>
            </div>
        </aside>
    </div>

    <!-- Main Content Area -->
    <div id="adminMainContent" class="flex-1 lg:pl-[18.75rem] flex flex-col min-w-0 transition-all duration-300 ease-out">
        <!-- Floating Glass Top Bar -->
        <header class="sticky top-0 z-30 px-4 sm:px-8 pt-3.5">
            <div class="admin-topbar h-16 rounded-2xl backdrop-blur-xl border shadow-xs px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" class="lg:hidden p-2 rounded-xl hover:bg-black/5 transition" onclick="toggleAdminSidebar(true)">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse hidden sm:inline-block"></span>
                            <h1 class="text-base sm:text-lg font-bold tracking-[-0.015em] truncate">@yield('page_title', 'Dashboard')</h1>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <!-- 5-Theme Color Palette Picker -->
                    <div class="hidden sm:flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border border-slate-300/40 bg-black/[0.03]" title="Switch Admin Color Theme">
                        <span class="text-[10px] font-bold uppercase tracking-wider opacity-65 mr-1 hidden xl:inline">Theme</span>
                        @foreach([
                            'sapphire' => ['#0284c7', 'Ocean Sapphire'],
                            'indigo' => ['#4f46e5', 'Slate Indigo'],
                            'emerald' => ['#059669', 'Emerald Forest'],
                            'amethyst' => ['#7c3aed', 'Royal Amethyst'],
                            'midnight' => ['#0f172a', 'Midnight Obsidian'],
                        ] as $themeKey => [$swatch, $themeName])
                            <button
                                type="button"
                                data-theme-btn="{{ $themeKey }}"
                                onclick="setAdminTheme('{{ $themeKey }}')"
                                title="{{ $themeName }}"
                                class="theme-swatch w-4 h-4 rounded-full transition-transform hover:scale-125 cursor-pointer ring-offset-2"
                                style="background-color: {{ $swatch }};"
                            ></button>
                        @endforeach
                    </div>

                    <!-- Quick Jump Button -->
                    <button type="button" onclick="toggleCommandPalette(true)" class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-black/[0.04] hover:bg-black/[0.08] text-xs font-semibold border border-slate-300/40 transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Jump</span>
                        <kbd class="px-1.5 py-0.5 text-[10px] rounded bg-white/80 text-slate-600 border border-slate-300/50">⌘K</kbd>
                    </button>

                    <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white admin-accent-btn hover:opacity-95 shadow-sm transition">
                        <span>Live Site</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>

                    <div class="flex items-center gap-2.5 pl-1">
                        <div class="hidden xl:block text-right">
                            <div class="text-xs font-bold leading-tight">{{ auth()->user()->name }}</div>
                            <div class="text-[11px] opacity-65">Administrator</div>
                        </div>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" title="Sign Out" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold hover:text-rose-600 hover:bg-rose-500/10 border border-slate-300/40 transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span class="hidden sm:inline">Sign Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content with Generous Spacing -->
        <main class="flex-1 px-4 sm:px-8 py-6 sm:py-8 max-w-[84rem] w-full mx-auto">
            <!-- Mobile Theme Bar -->
            <div class="sm:hidden mb-5 flex items-center justify-between px-3.5 py-2.5 rounded-2xl admin-surface border shadow-2xs">
                <span class="text-xs font-bold opacity-75">Admin Color Theme</span>
                <div class="flex items-center gap-2">
                    @foreach([
                        'sapphire' => ['#0284c7', 'Ocean Sapphire'],
                        'indigo' => ['#4f46e5', 'Slate Indigo'],
                        'emerald' => ['#059669', 'Emerald Forest'],
                        'amethyst' => ['#7c3aed', 'Royal Amethyst'],
                        'midnight' => ['#0f172a', 'Midnight Obsidian'],
                    ] as $themeKey => [$swatch, $themeName])
                        <button type="button" data-theme-btn="{{ $themeKey }}" onclick="setAdminTheme('{{ $themeKey }}')" title="{{ $themeName }}" class="theme-swatch w-5 h-5 rounded-full cursor-pointer" style="background-color: {{ $swatch }};"></button>
                    @endforeach
                </div>
            </div>

            @if(session('success'))
                <div id="adminSuccessToast" class="animate-enter mb-6 rounded-2xl bg-emerald-50/95 backdrop-blur-md border border-emerald-200 overflow-hidden shadow-lg shadow-emerald-500/10">
                    <div class="px-5 py-3.5 flex items-center justify-between gap-3 text-emerald-950">
                        <div class="flex items-center gap-3 text-sm font-semibold">
                            <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">✓</span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="document.getElementById('adminSuccessToast').remove()" class="text-emerald-700 hover:text-emerald-950 text-xs font-bold cursor-pointer">Dismiss</button>
                    </div>
                    <div class="h-1 bg-emerald-500/80 toast-bar"></div>
                </div>
            @endif

            @if(session('error'))
                <div class="animate-enter mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-5 py-4 text-sm font-semibold text-rose-800 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="animate-enter mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-5 text-sm text-rose-800 shadow-sm">
                    <p class="font-bold mb-1">Please fix the following issues:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<!-- Quick Command Palette Modal (Cmd+K) -->
<div id="commandPalette" class="hidden fixed inset-0 z-[70] bg-slate-950/70 backdrop-blur-sm p-4 pt-20 flex items-start justify-center" onclick="if(event.target === this) toggleCommandPalette(false)">
    <div class="w-full max-w-xl rounded-3xl bg-slate-900 border border-white/15 shadow-2xl overflow-hidden text-slate-200 animate-enter">
        <div class="p-4 border-b border-white/10 flex items-center gap-3">
            <svg class="w-5 h-5 text-sky-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" id="commandSearchInput" oninput="filterCommands(this.value)" placeholder="Jump to any CMS page, service, header, footer..." class="w-full bg-transparent text-sm text-white placeholder-slate-400 outline-none">
            <button type="button" onclick="toggleCommandPalette(false)" class="px-2 py-1 rounded-lg bg-white/10 text-[11px] font-bold text-slate-300 cursor-pointer">ESC</button>
        </div>
        <div id="commandResults" class="max-h-80 overflow-y-auto p-2.5 space-y-1">
            @foreach([
                ['Executive Dashboard', 'Overview & stats', route('admin.dashboard'), 'Dashboard'],
                ['Pages & Section Images', 'Edit Home, About, Services, Gallery, Contact', route('admin.pages.index'), 'CMS'],
                ['Services & Individual Views', 'Manage dynamic /services/{slug} pages', route('admin.services.index'), 'Services'],
                ['Create New Service Page', 'Publish a new individual service view', route('admin.services.create'), 'Action'],
                ['Header & Footer Menus', 'Add, reorder, or hide navbar & footer links', route('admin.navigation.index'), 'Menus'],
                ['Brand, Logos & Colors', 'Upload logos, favicon & theme colors', route('admin.settings.index', 'brand'), 'Settings'],
                ['Header Announcement & CTA', 'Top bar text, phone, sticky mode & button', route('admin.settings.index', 'header'), 'Settings'],
                ['Footer & Social Links', 'Pre-footer CTA, copyright & social URLs', route('admin.settings.index', 'footer'), 'Settings'],
                ['Contact Details & Map', 'Office address, hours & Google Map embed', route('admin.settings.index', 'contact'), 'Settings'],
                ['Gallery Manager', 'Upload & organize showcase images', route('admin.gallery.index'), 'Media'],
                ['Team Members', 'Edit About Us leadership team', route('admin.team.index'), 'Content'],
                ['Testimonials', 'Manage client reviews', route('admin.testimonials.index'), 'Content'],
                ['Client Inquiries', 'View & reply to contact submissions', route('admin.inquiries.index'), 'Leads'],
                ['Admin Account', 'Update email or password', route('admin.profile.edit'), 'Account'],
            ] as [$title, $desc, $url, $tag])
                <a href="{{ $url }}" data-cmd="{{ strtolower($title . ' ' . $desc . ' ' . $tag) }}" class="cmd-item flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-white/10 transition">
                    <div>
                        <div class="text-sm font-bold text-white">{{ $title }}</div>
                        <div class="text-xs text-slate-400">{{ $desc }}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-white/10 text-[10px] font-bold text-sky-300 uppercase">{{ $tag }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

<script>
    function toggleAdminSidebar(open) {
        var wrapper = document.getElementById('adminSidebarWrapper');
        var backdrop = document.getElementById('sidebarBackdrop');
        if (open) {
            wrapper.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            wrapper.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }

    function toggleDesktopSidebar() {
        document.body.classList.toggle('sidebar-collapsed');
        var collapsed = document.body.classList.contains('sidebar-collapsed');
        localStorage.setItem('adminSidebarCollapsed', collapsed ? '1' : '0');
        var icon = document.getElementById('collapseIcon');
        if (icon) {
            icon.style.transform = collapsed ? 'rotate(180deg)' : 'rotate(0deg)';
        }
    }

    function setAdminTheme(theme) {
        document.documentElement.setAttribute('data-admin-theme', theme);
        localStorage.setItem('adminColorTheme', theme);
        document.querySelectorAll('[data-theme-btn]').forEach(function (btn) {
            var active = btn.getAttribute('data-theme-btn') === theme;
            btn.classList.toggle('ring-2', active);
            btn.classList.toggle('ring-sky-500', active);
            btn.classList.toggle('scale-110', active);
        });
    }

    function toggleCommandPalette(force) {
        var modal = document.getElementById('commandPalette');
        var input = document.getElementById('commandSearchInput');
        if (!modal) return;
        var shouldOpen = typeof force === 'boolean' ? force : modal.classList.contains('hidden');
        modal.classList.toggle('hidden', !shouldOpen);
        if (shouldOpen && input) {
            input.value = '';
            filterCommands('');
            setTimeout(function () { input.focus(); }, 40);
        }
    }

    function filterCommands(q) {
        var query = q.trim().toLowerCase();
        document.querySelectorAll('.cmd-item').forEach(function (el) {
            var hay = el.getAttribute('data-cmd') || '';
            el.classList.toggle('hidden', query !== '' && !hay.includes(query));
        });
    }

    function previewAdminImage(input, previewId, emptyId) {
        var file = input.files && input.files[0];
        var preview = document.getElementById(previewId);
        var empty = document.getElementById(emptyId);
        if (!file || !preview) return;
        var reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (empty) empty.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    document.addEventListener('DOMContentLoaded', function () {
        var currentTheme = localStorage.getItem('adminColorTheme') || 'sapphire';
        setAdminTheme(currentTheme);
        if (document.body.classList.contains('sidebar-collapsed')) {
            var icon = document.getElementById('collapseIcon');
            if (icon) icon.style.transform = 'rotate(180deg)';
        }
    });
</script>
@stack('scripts')
</body>
</html>
