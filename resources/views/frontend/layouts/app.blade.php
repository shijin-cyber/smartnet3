<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('meta_title', $siteSettings['meta_default_title'] ?? ($siteSettings['site_name'] ?? 'Smartnet Informatics'))</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['meta_default_description'] ?? '')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if(!empty($siteSettings['site_favicon']))
        <link rel="icon" href="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_favicon']) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ep-site min-h-screen flex flex-col bg-white text-[#333333] antialiased selection:bg-[#FF6600] selection:text-white overflow-x-hidden">

    <!-- Top Dark Corporate Info Bar -->
    @if(($siteSettings['header_announcement_enabled'] ?? '1') === '1')
        <div class="bg-[#1C1C1C] text-[#E5E5E5] text-[12px]">
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8 h-9 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF6600] shrink-0"></span>
                    <span class="truncate">{{ $siteSettings['header_announcement_text'] ?? 'Trusted System Integration Partner Since 2002 — Kochi, Kerala' }}</span>
                </div>
                <div class="hidden md:flex items-center gap-6 text-[12px] text-[#CCCCCC] shrink-0">
                    @if(!empty($siteSettings['header_phone']))
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['header_phone']) }}" class="hover:text-[#FF6600] transition inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#FF6600]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $siteSettings['header_phone'] }}</span>
                        </a>
                    @endif
                    @if(!empty($siteSettings['header_email']))
                        <a href="mailto:{{ $siteSettings['header_email'] }}" class="hover:text-[#007BFF] transition inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#007BFF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ $siteSettings['header_email'] }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Clean White Sticky Navbar (Electrapower Style) -->
    <header class="{{ ($siteSettings['header_sticky'] ?? '1') === '1' ? 'sticky top-0 z-40' : 'relative z-40' }} bg-white/95 backdrop-blur-md border-b border-[#E5E5E5] shadow-[0_2px_16px_rgba(0,0,0,0.06)]">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8 h-[76px] flex items-center justify-between gap-4">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                @if(!empty($siteSettings['site_logo']))
                    <img src="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}" class="h-10 w-auto">
                @else
                    <span class="w-10 h-10 rounded-lg bg-[#007BFF] text-white font-bold text-sm flex items-center justify-center shadow-sm">SN</span>
                    <span class="text-lg font-bold tracking-tight text-[#1C1C1C]">
                        <span class="text-[#007BFF]">Smartnet</span> <span class="text-[#FF6600]">Informatics</span>
                    </span>
                @endif
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-7 lg:gap-9">
                @foreach($headerNav as $nav)
                    @php
                        $navPath = trim(parse_url($nav->url, PHP_URL_PATH) ?? '/', '/');
                        $currentPath = trim(request()->path(), '/');
                        $isCurrent = $navPath === $currentPath || ($navPath === 'services' && str_starts_with($currentPath, 'services'));
                    @endphp
                    <a href="{{ $nav->url }}"
                       @if($nav->open_in_new_tab) target="_blank" rel="noopener" @endif
                       class="relative py-2 text-[13.5px] font-medium uppercase tracking-[0.04em] transition {{ $isCurrent ? 'text-[#007BFF]' : 'text-[#333333] hover:text-[#007BFF]' }}">
                        {{ $nav->label }}
                        <span class="absolute left-0 right-0 -bottom-0.5 h-[2.5px] rounded-full bg-[#FF6600] transition-transform origin-left duration-200 {{ $isCurrent ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                    </a>
                @endforeach
            </nav>

            <!-- Orange Rounded-Full Pill CTA -->
            <div class="flex items-center gap-3">
                @if(!empty($siteSettings['header_cta_text']))
                    <a href="{{ $siteSettings['header_cta_url'] ?? '/contact' }}" class="hidden sm:inline-flex items-center gap-2 px-6 py-2.5 ep-btn-orange text-[13px] font-semibold uppercase tracking-[0.04em]">
                        <span>{{ $siteSettings['header_cta_text'] }}</span>
                        <span>→</span>
                    </a>
                @endif

                <button type="button" onclick="document.getElementById('epMobileMenu').classList.toggle('hidden')" class="md:hidden w-10 h-10 rounded-lg border border-[#E0E0E0] bg-[#F7F7F7] flex items-center justify-center text-[#1C1C1C]" aria-label="Toggle Menu">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="epMobileMenu" class="hidden md:hidden bg-white border-t border-[#E5E5E5] shadow-lg">
            <div class="px-5 py-3 divide-y divide-[#F0F0F0]">
                @foreach($headerNav as $nav)
                    <a href="{{ $nav->url }}"
                       @if($nav->open_in_new_tab) target="_blank" rel="noopener" @endif
                       class="flex items-center justify-between py-3.5 text-sm font-medium uppercase tracking-wide text-[#333333] hover:text-[#007BFF]">
                        <span>{{ $nav->label }}</span>
                        <span class="text-[#FF6600]">→</span>
                    </a>
                @endforeach
            </div>
            @if(!empty($siteSettings['header_cta_text']))
                <div class="px-5 pb-5 pt-2">
                    <a href="{{ $siteSettings['header_cta_url'] ?? '/contact' }}" class="block text-center py-3 ep-btn-orange text-sm font-semibold uppercase tracking-wide">
                        {{ $siteSettings['header_cta_text'] }} →
                    </a>
                </div>
            @endif
        </div>
    </header>

    <!-- Main Page Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Pre-Footer Dark CTA Strip (Electrapower Style) -->
    @if(!empty($siteSettings['footer_cta_title']))
        <section class="relative bg-[#1C1C1C] text-white py-16 sm:py-20 overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_85%_20%,rgba(0,123,255,0.2),transparent_45%),radial-gradient(circle_at_15%_85%,rgba(255,102,0,0.18),transparent_45%)] pointer-events-none"></div>
            <div class="relative max-w-[1360px] mx-auto px-4 sm:px-8 flex flex-col lg:flex-row lg:items-center justify-between gap-8 ep-reveal">
                <div class="max-w-2xl">
                    @if(!empty($siteSettings['footer_cta_badge']))
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold uppercase tracking-[0.1em] text-[#FF7F45] mb-4">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#FF6600]"></span>
                            {{ $siteSettings['footer_cta_badge'] }}
                        </span>
                    @endif
                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight leading-tight text-white">
                        {{ $siteSettings['footer_cta_title'] }}
                    </h2>
                    @if(!empty($siteSettings['footer_cta_subtitle']))
                        <p class="mt-3.5 text-[15px] text-[#CCCCCC] leading-relaxed">{{ $siteSettings['footer_cta_subtitle'] }}</p>
                    @endif
                </div>

                @if(!empty($siteSettings['footer_cta_button_text']))
                    <div class="shrink-0">
                        <a href="{{ $siteSettings['footer_cta_button_url'] ?? '/contact' }}" class="inline-flex items-center gap-2.5 px-8 py-4 ep-btn-orange text-[14px] font-semibold uppercase tracking-[0.04em]">
                            <span>{{ $siteSettings['footer_cta_button_text'] }}</span>
                            <span>→</span>
                        </a>
                    </div>
                @endif
            </div>
        </section>
    @endif

    <!-- Corporate Dark Charcoal Footer -->
    <footer class="bg-[#141414] text-[#B8B8B8] border-t border-white/10">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8 pt-14 pb-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
                <!-- Brand -->
                <div class="lg:col-span-4 space-y-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        @if(!empty($siteSettings['site_logo_dark']))
                            <img src="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_logo_dark']) }}" alt="{{ $siteSettings['site_name'] ?? 'Smartnet' }}" class="h-10 w-auto">
                        @else
                            <span class="text-xl font-bold text-white"><span class="text-[#007BFF]">Smartnet</span> <span class="text-[#FF6600]">Informatics</span></span>
                        @endif
                    </a>
                    <p class="text-[14px] leading-relaxed text-[#A8A8A8] max-w-sm">{{ $siteSettings['footer_about_text'] ?? '' }}</p>

                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        @foreach([
                            'social_linkedin' => 'in',
                            'social_twitter' => 'x',
                            'social_instagram' => 'ig',
                            'social_facebook' => 'fb',
                            'social_whatsapp' => 'wa',
                        ] as $key => $short)
                            @if(!empty($siteSettings[$key]))
                                <a href="{{ $siteSettings[$key] }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#FF6600] text-white flex items-center justify-center text-xs font-semibold uppercase transition">
                                    {{ $short }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="lg:col-span-2">
                    <h3 class="text-[13px] font-bold uppercase tracking-[0.08em] text-white mb-5 pb-2 border-b-2 border-[#007BFF] inline-block">Quick Links</h3>
                    <ul class="space-y-3 text-[13.5px]">
                        @foreach($footerQuickNav as $item)
                            <li>
                                <a href="{{ $item->url }}" @if($item->open_in_new_tab) target="_blank" rel="noopener" @endif class="hover:text-[#FF6600] transition">
                                    → {{ $item->label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Services -->
                <div class="lg:col-span-3">
                    <h3 class="text-[13px] font-bold uppercase tracking-[0.08em] text-white mb-5 pb-2 border-b-2 border-[#FF6600] inline-block">Our Services</h3>
                    <ul class="space-y-3 text-[13.5px]">
                        @foreach($navServices as $svc)
                            <li>
                                <a href="{{ route('services.show', $svc->slug) }}" class="hover:text-[#007BFF] transition">
                                    {{ $svc->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="lg:col-span-3 space-y-3.5 text-[13.5px]">
                    <h3 class="text-[13px] font-bold uppercase tracking-[0.08em] text-white mb-5 pb-2 border-b-2 border-[#007BFF] inline-block">Contact Us</h3>
                    @if(!empty($siteSettings['contact_address']))
                        <p class="whitespace-pre-line leading-relaxed text-[#B8B8B8]">{{ $siteSettings['contact_address'] }}</p>
                    @endif
                    @if(!empty($siteSettings['contact_phone']))
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone']) }}" class="block font-semibold text-white hover:text-[#FF6600] transition">{{ $siteSettings['contact_phone'] }}</a>
                    @endif
                    @if(!empty($siteSettings['contact_email']))
                        <a href="mailto:{{ $siteSettings['contact_email'] }}" class="block text-[#5793ED] hover:text-[#FF6600] transition">{{ $siteSettings['contact_email'] }}</a>
                    @endif
                    @if($footerLegalNav->isNotEmpty())
                        <div class="pt-3 flex flex-wrap gap-x-4 gap-y-2 text-[12px] text-[#909090]">
                            @foreach($footerLegalNav as $legal)
                                <a href="{{ $legal->url }}" class="hover:text-white transition">{{ $legal->label }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-[12.5px] text-[#8E8E8E]">
                <div>{{ $siteSettings['footer_copyright'] ?? '© ' . date('Y') . ' Smartnet Informatics. All rights reserved.' }}</div>
                <div class="flex items-center gap-4">
                    <span class="hidden sm:inline">{{ $siteSettings['footer_bottom_note'] ?? '' }}</span>
                    <a href="{{ route('admin.login') }}" class="px-3.5 py-1 rounded-full border border-white/20 text-white/80 hover:border-[#FF6600] hover:text-[#FF6600] text-[11px] font-medium transition">Admin CMS</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
