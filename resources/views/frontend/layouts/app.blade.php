<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $metaTitle = trim($__env->yieldContent('meta_title')) ?: ($siteSettings['meta_default_title'] ?? ($siteSettings['site_name'] ?? 'Smartnet Informatics'));
        $metaDesc = trim($__env->yieldContent('meta_description')) ?: ($siteSettings['meta_default_description'] ?? '');
        $ogImage = trim($__env->yieldContent('og_image')) ?: url(\App\Models\SiteSetting::mediaUrl('cms/smartnet-live/dc1.png'));
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=JetBrains+Mono:wght@500;600&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    @if(!empty($siteSettings['site_favicon']))
        <link rel="icon" href="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_favicon']) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isHome = request()->routeIs('home');
@endphp
<body class="ep-site min-h-screen flex flex-col bg-white text-[#16263B] antialiased selection:bg-[#007BFF] selection:text-white overflow-x-hidden">
    <!-- Top Scroll Progress Hairline -->
    <div id="epScrollProgress" class="ep-scroll-progress" aria-hidden="true"></div>

    <!-- Top Chrome: Transparent Over Sapphire Hero on Home, Crisp White on Scroll & Inner Pages -->
    <header id="epHeader" class="hw-header z-40 {{ $isHome ? 'hw-header-overlay' : (($siteSettings['header_sticky'] ?? '1') === '1' ? 'sticky top-0 hw-header-solid' : 'relative hw-header-solid') }}">
        @if(($siteSettings['header_announcement_enabled'] ?? '1') === '1')
            <div class="hw-topbar border-b text-[11px] font-mono-label tracking-[0.05em]">
                <div class="max-w-[1400px] mx-auto px-5 sm:px-10 h-8 flex items-center justify-between gap-4">
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FF6600] shrink-0"></span>
                        <span class="truncate">{{ $siteSettings['header_announcement_text'] ?? 'Trusted System Integration Partner Since 2002 — Kochi, Kerala' }}</span>
                    </span>
                    <div class="hidden md:flex items-center gap-6 shrink-0">
                        @if(!empty($siteSettings['header_phone']))
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['header_phone']) }}" class="hover:text-[#FF8C42] transition">
                                {{ $siteSettings['header_phone'] }}
                            </a>
                        @endif
                        @if(!empty($siteSettings['header_email']))
                            <a href="mailto:{{ $siteSettings['header_email'] }}" class="hover:text-[#FF8C42] transition">
                                {{ $siteSettings['header_email'] }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="max-w-[1400px] mx-auto px-5 sm:px-10 h-[74px] flex items-center justify-between gap-4">
            <!-- Brand Wordmark (Light over Sapphire Hero, Color on White Navbar) -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <span class="hw-logo-light items-center">
                    @if(!empty($siteSettings['site_logo_dark']) || !empty($siteSettings['site_logo']))
                        <img src="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_logo_dark'] ?: $siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}" class="h-8 sm:h-9 w-auto object-contain transition-opacity duration-300 group-hover:opacity-85">
                    @else
                        <span class="font-display text-lg font-extrabold uppercase tracking-[0.06em] text-white">
                            {{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}
                        </span>
                    @endif
                </span>
                <span class="hw-logo-dark items-center">
                    @if(!empty($siteSettings['site_logo']))
                        <img src="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}" class="h-9 w-auto transition-opacity duration-300 group-hover:opacity-85">
                    @else
                        <span class="font-display text-lg font-extrabold uppercase tracking-[0.06em]">
                            <span class="text-[#007BFF]">Smartnet</span> <span class="text-[#FF6600]">Informatics</span>
                        </span>
                    @endif
                </span>
            </a>

            <!-- Minimalist Uppercase Navigation -->
            <nav class="hidden md:flex items-center gap-8 lg:gap-10">
                @foreach($headerNav as $nav)
                    @php
                        $navPath = trim(parse_url($nav->url, PHP_URL_PATH) ?? '/', '/');
                        $currentPath = trim(request()->path(), '/');
                        $isCurrent = $navPath === $currentPath || ($navPath === 'services' && str_starts_with($currentPath, 'services'));
                    @endphp
                    <a href="{{ $nav->url }}"
                       @if($nav->open_in_new_tab) target="_blank" rel="noopener" @endif
                       class="hw-nav-link group relative py-1.5 font-display text-[12px] font-bold uppercase tracking-[0.12em] transition {{ $isCurrent ? 'is-active' : '' }}">
                        {{ $nav->label }}
                        <span class="hw-nav-underline absolute left-0 right-0 -bottom-0.5 h-[2.5px] transition-transform origin-left duration-300 {{ $isCurrent ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                    </a>
                @endforeach
            </nav>

            <!-- Crisp Sharp CTA -->
            <div class="flex items-center gap-3">
                @if(!empty($siteSettings['header_cta_text']))
                    <a href="{{ $siteSettings['header_cta_url'] ?? '/contact' }}" class="hw-header-cta hidden sm:inline-flex items-center gap-2 px-5 py-2.5 border-2 rounded-[2px] font-display text-[11.5px] font-bold uppercase tracking-[0.08em] transition duration-200 hover:-translate-y-0.5">
                        <span>{{ $siteSettings['header_cta_text'] }}</span>
                    </a>
                @endif

                <button type="button" onclick="document.getElementById('epMobileMenu').classList.toggle('hidden')" class="hw-menu-btn md:hidden w-10 h-10 border flex items-center justify-center transition" aria-label="Toggle Menu">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="epMobileMenu" class="hidden md:hidden bg-white border-t border-[#0B2545]/10 shadow-xl">
            <div class="px-6 py-4 divide-y divide-[#0B2545]/8">
                @foreach($headerNav as $nav)
                    <a href="{{ $nav->url }}"
                       @if($nav->open_in_new_tab) target="_blank" rel="noopener" @endif
                       class="flex items-center justify-between py-4 font-display text-sm font-bold uppercase tracking-[0.1em] text-[#0B2545] hover:text-[#007BFF]">
                        <span>{{ $nav->label }}</span>
                        <span class="text-[#FF6600]">→</span>
                    </a>
                @endforeach
            </div>
            @if(!empty($siteSettings['header_cta_text']))
                <div class="px-6 pb-6 pt-2">
                    <a href="{{ $siteSettings['header_cta_url'] ?? '/contact' }}" class="w-full justify-center py-3 hw-btn-navy text-xs">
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

    <!-- Pre-Footer Royal Sapphire Editorial CTA Band -->
    @if(!empty($siteSettings['footer_cta_title']))
        <section class="relative bg-gradient-to-br from-[#0B3B6B] via-[#0F5298] to-[#082C54] text-white pt-24 pb-20 sm:pt-28 sm:pb-24 overflow-hidden">
            <div class="hw-grain absolute inset-0 opacity-60"></div>
            <div class="relative z-10 max-w-[1400px] mx-auto px-5 sm:px-10">
                <div class="hw-bar mb-14" aria-hidden="true"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-end ep-reveal">
                    <div class="lg:col-span-8">
                        @if(!empty($siteSettings['footer_cta_badge']))
                            <p class="font-mono-label text-[11px] font-semibold uppercase tracking-[0.18em] text-[#FFB07C] mb-5">
                                {{ $siteSettings['footer_cta_badge'] }}
                            </p>
                        @endif
                        <h2 class="font-display text-4xl sm:text-5xl lg:text-[62px] font-extrabold uppercase tracking-[-0.03em] leading-[0.98] text-white">
                            {{ $siteSettings['footer_cta_title'] }}
                        </h2>
                        @if(!empty($siteSettings['footer_cta_subtitle']))
                            <p class="mt-6 text-[15.5px] sm:text-[16.5px] text-white/80 leading-relaxed max-w-2xl">
                                {{ $siteSettings['footer_cta_subtitle'] }}
                            </p>
                        @endif
                    </div>

                    @if(!empty($siteSettings['footer_cta_button_text']))
                        <div class="lg:col-span-4 flex lg:justify-end">
                            <a href="{{ $siteSettings['footer_cta_button_url'] ?? '/contact' }}" class="hw-btn-light px-9 py-4 text-[13px]">
                                <span>{{ $siteSettings['footer_cta_button_text'] }}</span>
                                <span class="ep-btn-arrow">→</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <!-- Deep Midnight Navy Footer -->
    <footer class="bg-[#081F38] text-white/70 border-t border-white/10">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-10 pt-16 pb-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12">
                <!-- Brand -->
                <div class="lg:col-span-4 space-y-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        @if(!empty($siteSettings['site_logo_dark']) || !empty($siteSettings['site_logo']))
                            <img src="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_logo_dark'] ?: $siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'Smartnet' }}" class="h-9 w-auto object-contain">
                        @else
                            <span class="font-display text-xl font-extrabold uppercase tracking-[0.06em] text-white">
                                {{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}
                            </span>
                        @endif
                    </a>
                    <p class="text-[14px] leading-relaxed text-white/65 max-w-sm">{{ $siteSettings['footer_about_text'] ?? '' }}</p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        @foreach([
                            'social_linkedin' => 'LinkedIn',
                            'social_twitter' => 'X',
                            'social_instagram' => 'Instagram',
                            'social_facebook' => 'Facebook',
                            'social_whatsapp' => 'WhatsApp',
                        ] as $key => $label)
                            @if(!empty($siteSettings[$key]))
                                <a href="{{ $siteSettings[$key] }}" target="_blank" rel="noopener" class="font-mono-label text-[11px] uppercase tracking-[0.1em] text-white/70 hover:text-[#FF8C42] border-b border-transparent hover:border-[#FF8C42] pb-0.5 transition">
                                    {{ $label }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="lg:col-span-2">
                    <h3 class="font-mono-label text-[11px] font-semibold uppercase tracking-[0.16em] text-[#7EC1FF] mb-5">Navigation</h3>
                    <ul class="space-y-3 text-[13.5px]">
                        @foreach($footerQuickNav as $item)
                            <li>
                                <a href="{{ $item->url }}" @if($item->open_in_new_tab) target="_blank" rel="noopener" @endif class="text-white/70 hover:text-white transition">
                                    {{ $item->label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Services -->
                <div class="lg:col-span-3">
                    <h3 class="font-mono-label text-[11px] font-semibold uppercase tracking-[0.16em] text-[#FF9B5C] mb-5">Solutions</h3>
                    <ul class="space-y-3 text-[13.5px]">
                        @foreach($navServices as $svc)
                            <li>
                                <a href="{{ route('services.show', $svc->slug) }}" class="text-white/70 hover:text-white transition">
                                    {{ $svc->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="lg:col-span-3 space-y-3.5 text-[13.5px]">
                    <h3 class="font-mono-label text-[11px] font-semibold uppercase tracking-[0.16em] text-[#7EC1FF] mb-5">Contact</h3>
                    @if(!empty($siteSettings['contact_address']))
                        <p class="whitespace-pre-line leading-relaxed text-white/65">{{ $siteSettings['contact_address'] }}</p>
                    @endif
                    @if(!empty($siteSettings['contact_phone']))
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone']) }}" class="block font-display font-bold text-base text-white underline underline-offset-4 hover:text-[#FF8C42] transition">{{ $siteSettings['contact_phone'] }}</a>
                    @endif
                    @if(!empty($siteSettings['contact_email']))
                        <a href="mailto:{{ $siteSettings['contact_email'] }}" class="block font-display font-bold text-base text-white underline underline-offset-4 hover:text-[#7EC1FF] transition">{{ $siteSettings['contact_email'] }}</a>
                    @endif
                    @if($footerLegalNav->isNotEmpty())
                        <div class="pt-3 flex flex-wrap gap-x-4 gap-y-2 text-[12px] text-white/50">
                            @foreach($footerLegalNav as $legal)
                                <a href="{{ $legal->url }}" class="hover:text-white transition">{{ $legal->label }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-14 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-[12px] text-white/50 font-mono-label">
                <div>{{ $siteSettings['footer_copyright'] ?? '© ' . date('Y') . ' Smartnet Informatics. All rights reserved.' }}</div>
                <div class="flex items-center gap-5">
                    <span class="hidden sm:inline">{{ $siteSettings['footer_bottom_note'] ?? '' }}</span>
                    <a href="{{ route('admin.login') }}" class="text-white/75 hover:text-[#FF8C42] border-b border-white/30 hover:border-[#FF8C42] pb-0.5 transition">Admin CMS</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Action Dock (WhatsApp + Back to Top) -->
    <div class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-2.5">
        <button type="button" id="epBackToTop" aria-label="Back to top"
                class="hw-fab opacity-0 translate-y-3 pointer-events-none w-11 h-11 bg-[#0B3B6B] hover:bg-[#FF6600] text-white border border-white/20 shadow-lg flex items-center justify-center transition-all duration-300 cursor-pointer">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
        </button>
        @if(!empty($siteSettings['social_whatsapp']))
            <a href="{{ $siteSettings['social_whatsapp'] }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
               class="group flex items-center gap-2.5 h-12 px-3.5 bg-[#25D366] hover:bg-[#1EB958] text-white shadow-[0_12px_28px_-8px_rgba(37,211,102,0.6)] transition-all duration-300 hover:-translate-y-0.5 rounded-[2px]">
                <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5.1-1.3A10 10 0 1012 2zm5.5 14.3c-.2.6-1.4 1.2-1.9 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8 0-1.3.7-2 1-2.2.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.4.2.5.7 1.8.8 1.9.1.1.1.3 0 .4-.1.2-.1.3-.3.4l-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.5 1.5.3.1.5.1.6-.1.2-.2.7-.8.9-1.1.2-.3.4-.2.6-.1.2.1 1.6.7 1.8.9.3.1.4.2.5.3.1.2.1.7-.1 1.3z"/></svg>
                <span class="hidden sm:inline font-display text-[11.5px] font-bold uppercase tracking-[0.08em]">WhatsApp</span>
            </a>
        @endif
    </div>

    @stack('scripts')
</body>
</html>
