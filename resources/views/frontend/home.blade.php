@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: ($siteSettings['meta_default_title'] ?? 'Smartnet Informatics'))
@section('meta_description', $page?->meta_description ?: ($siteSettings['meta_default_description'] ?? ''))

@section('content')
    @php
        $extra = $page?->extra_data ?? [];
        $hasCustomHeroTitle = !empty($page?->hero_title) && strtoupper(trim($page->hero_title)) !== 'SMARTNET INFORMATICS';
        $heroSlides = [
            [
                'line_1' => 'SMARTNET',
                'line_2' => 'INFORMATICS',
                'is_primary' => true,
                'subtitle' => $page?->hero_subtitle ?: 'Your trusted integration partner for Information Technology, Audio/Visual, Electronic Security & Power Solutions since 2002.',
                'image' => $page?->hero_image ?: 'cms/smartnet-live/dc1.png',
                'cta_text' => $page?->hero_cta_text ?: 'Our Services',
                'cta_url' => $page?->hero_cta_url ?: route('services'),
            ],
            [
                'line_1' => 'ENTERPRISE',
                'line_2' => 'NETWORKING',
                'is_primary' => false,
                'subtitle' => 'ANSI/TIA-942 aligned data centers, multi-cloud platforms (AWS, Azure, Google Cloud), and high-availability wired & wireless networks.',
                'image' => 'cms/smartnet-live/esec1.jpg',
                'cta_text' => 'Explore Solutions',
                'cta_url' => route('services'),
            ],
            [
                'line_1' => 'AUDIO VISUAL',
                'line_2' => '& SECURITY',
                'is_primary' => false,
                'subtitle' => 'Smart boardrooms, auditoriums, video conferencing, ANPR surveillance, biometric access control, and Online UPS power backup.',
                'image' => 'cms/smartnet-live/its1.jpg',
                'cta_text' => 'View Projects',
                'cta_url' => route('gallery'),
            ],
        ];
        $heroPhone = $siteSettings['contact_phone'] ?? ($siteSettings['header_phone'] ?? '+91 98461 36665');
        $heroEmail = $siteSettings['contact_email'] ?? ($siteSettings['header_email'] ?? 'info@smartnetinfo.com');
        $partnerMarks = [
            ['name' => 'Microsoft', 'svg' => '<svg class="w-5 h-5 shrink-0 fill-current" viewBox="0 0 24 24"><path d="M1 1h10v10H1V1zm12 0h10v10H13V1zM1 13h10v10H1V13zm12 0h10v10H13V13z"/></svg>'],
            ['name' => 'Google Cloud', 'svg' => '<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.5 19h11a4.5 4.5 0 00.9-8.9A6 6 0 006.7 8.4 4.5 4.5 0 006.5 19z"/></svg>'],
            ['name' => 'AWS', 'svg' => '<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15c3.5 2.5 8.5 3.5 14 2m0 0l-2-2m2 2l-2 2.5M6 10l2-5 2 5m5-5v5m-3-5h6"/></svg>'],
            ['name' => 'VMware', 'svg' => '<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><rect x="3" y="3" width="11" height="11" rx="1.5"/><rect x="10" y="10" width="11" height="11" rx="1.5"/></svg>'],
            ['name' => 'Dell', 'svg' => '<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 9.5h2a2.5 2.5 0 010 5h-2v-5zm7 0v5h2"/></svg>'],
            ['name' => 'Check Point', 'svg' => '<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>'],
            ['name' => 'Arcserve', 'svg' => '<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12a8 8 0 0114-5.3L20 9m0-5v5h-5m5 3a8 8 0 01-14 5.3L4 15m0 5v-5h5"/></svg>'],
            ['name' => 'SAP', 'svg' => '<svg class="w-5 h-5 shrink-0 fill-current" viewBox="0 0 24 24"><path d="M2 5h20l-6 14H2V5zm4 4v6h3.2l2.3-4.2L13.8 15H16l3-6H6z" opacity=".9"/></svg>'],
        ];
        $sectors = ['Enterprise', 'Public Sector', 'Banking & Finance', 'Retail', 'Healthcare', 'Education', 'Manufacturing', 'Hospitality'];
    @endphp

    <!-- =========================================================
         01. HALWILL-STYLE FULL-BLEED POSTER HERO (Royal Sapphire)
         Massive stacked ALL-CAPS title · Short editorial copy
         Sleek orange->blue hairline divider · Underlined contact strip
         ========================================================= -->
    <section id="epHeroSection" class="relative w-full bg-gradient-to-br from-[#082C54] via-[#0B3B6B] to-[#0F5298] text-white min-h-[680px] sm:min-h-[720px] lg:min-h-[760px] h-[94svh] max-h-[960px] flex flex-col justify-between overflow-hidden" style="--ep-slide-dur: 6500ms;">
        <!-- Subtle ambient glow -->
        <div class="absolute -top-32 right-[10%] w-[520px] h-[520px] rounded-full bg-[#3B9BFF]/25 blur-[130px] pointer-events-none z-[2]"></div>
        <div class="absolute bottom-10 left-[4%] w-[360px] h-[360px] rounded-full bg-[#FF6600]/20 blur-[120px] pointer-events-none z-[2]"></div>

        @foreach($heroSlides as $sIdx => $slide)
            <div data-ep-slide="{{ $sIdx }}" class="ep-slide {{ $sIdx === 0 ? 'is-active' : '' }} absolute inset-0">
                @if(!empty($slide['image']))
                    <div data-hw-parallax class="absolute inset-0 will-change-transform">
                        <img src="{{ \App\Models\SiteSetting::mediaUrl($slide['image']) }}"
                             alt="{{ $slide['line_1'] }} {{ $slide['line_2'] }}"
                             class="ep-hero-bg-img absolute inset-0 w-full h-full object-cover opacity-38">
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-br from-[#062140]/92 via-[#0B3B6B]/70 to-[#0F5298]/52"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#07264A]/80 via-transparent to-[#07264A]/45"></div>
                <div class="hw-grain absolute inset-0"></div>

                <!-- Massive Stacked Poster Copy Positioned Cleanly Above Bottom Strip -->
                <div class="relative z-10 max-w-[1400px] mx-auto px-5 sm:px-10 h-full flex flex-col justify-center pt-28 pb-48 sm:pb-52">
                    <div class="max-w-4xl">
                        <h1 class="font-display font-extrabold uppercase text-white tracking-[-0.025em] leading-[0.9] text-[44px] sm:text-[70px] md:text-[88px] lg:text-[110px]">
                            @if($slide['is_primary'] && $hasCustomHeroTitle)
                                <span class="hw-mask-line"><span class="hw-mask-inner hw-delay-1">{{ $page->hero_title }}</span></span>
                            @else
                                <span class="hw-mask-line"><span class="hw-mask-inner hw-delay-1">{{ $slide['line_1'] }}</span></span>
                                <span class="hw-mask-line"><span class="hw-mask-inner hw-delay-2 text-[#FFE0CC]">{{ $slide['line_2'] }}</span></span>
                            @endif
                        </h1>

                        <p class="ep-hero-stagger ep-hero-stagger-1 mt-6 sm:mt-8 max-w-[440px] text-[15px] sm:text-[16.5px] text-white/90 leading-[1.65] font-normal">
                            {{ $slide['subtitle'] }}
                        </p>

                        <div class="ep-hero-stagger hw-stagger-meta mt-7 flex flex-wrap items-center gap-6">
                            <a href="{{ $slide['cta_url'] }}" class="hw-underline font-display text-[13px] font-bold uppercase tracking-[0.12em] text-white hover:text-[#FFB07C]">
                                <span>{{ $slide['cta_text'] }}</span>
                                <span class="ep-btn-arrow">→</span>
                            </a>
                            <a href="{{ route('contact') }}" class="font-display text-[12px] font-semibold uppercase tracking-[0.12em] text-white/75 hover:text-white transition">
                                Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Minimal Right-Side Slide Controls -->
        <div class="hidden sm:flex items-center gap-3 absolute right-10 top-1/2 -translate-y-1/2 z-20 flex-col">
            <button type="button" id="epHeroPrev" class="w-10 h-10 border border-white/30 bg-white/10 hover:bg-[#FF6600] hover:border-[#FF6600] text-white flex items-center justify-center backdrop-blur-sm transition cursor-pointer" aria-label="Previous slide">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" id="epHeroNext" class="w-10 h-10 border border-white/30 bg-white/10 hover:bg-[#FF6600] hover:border-[#FF6600] text-white flex items-center justify-center backdrop-blur-sm transition cursor-pointer" aria-label="Next slide">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        <!-- Bottom Sleek Divider + Direct Contact Strip -->
        <div class="relative z-20 mt-auto w-full max-w-[1400px] mx-auto px-5 sm:px-10 pb-8 sm:pb-10">
            <div class="flex items-center justify-between gap-4 mb-5">
                <span class="font-mono-label text-[10.5px] uppercase tracking-[0.18em] text-white/75 flex items-center gap-2">
                    <span class="w-2 h-2 bg-[#FF6600]"></span>
                    {{ $page?->hero_badge ?: 'EST. 2002 // KOCHI, INDIA' }}
                </span>
                <div class="flex items-center gap-2">
                    @foreach($heroSlides as $dIdx => $_)
                        <button type="button" data-ep-dot="{{ $dIdx }}" class="ep-dot {{ $dIdx === 0 ? 'is-active' : '' }} cursor-pointer" aria-label="Slide {{ $dIdx + 1 }}">
                            <span class="ep-dot-fill"></span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Sleek 2px Hairline Accent Divider (Draws Left-to-Right) -->
            <div class="hw-bar hw-bar-hero" aria-hidden="true"></div>

            <!-- Contact Info & Social Icons Underneath -->
            <div class="mt-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-white">
                <div class="flex flex-wrap items-center gap-x-10 gap-y-2">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $heroPhone) }}" class="font-display text-[17px] sm:text-[20px] font-bold tracking-[0.01em] text-white underline underline-offset-4 decoration-2 hover:text-[#FFB07C] transition">
                        {{ $heroPhone }}
                    </a>
                    <a href="mailto:{{ $heroEmail }}" class="font-display text-[17px] sm:text-[20px] font-bold tracking-[0.01em] text-white underline underline-offset-4 decoration-2 hover:text-[#FFB07C] transition">
                        {{ $heroEmail }}
                    </a>
                </div>

                <div class="flex items-center gap-5 text-white">
                    @if(!empty($siteSettings['social_facebook']))
                        <a href="{{ $siteSettings['social_facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook" class="hover:text-[#FFB07C] transition">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/></svg>
                        </a>
                    @endif
                    @if(!empty($siteSettings['social_instagram']))
                        <a href="{{ $siteSettings['social_instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram" class="hover:text-[#FFB07C] transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                        </a>
                    @endif
                    @if(!empty($siteSettings['social_twitter']))
                        <a href="{{ $siteSettings['social_twitter'] }}" target="_blank" rel="noopener" aria-label="X" class="hover:text-[#FFB07C] transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    @endif
                    @if(!empty($siteSettings['social_linkedin']))
                        <a href="{{ $siteSettings['social_linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn" class="hover:text-[#FFB07C] transition">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M19 3a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14m-.5 15.5v-5.3a3.26 3.26 0 00-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 011.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 001.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 00-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        </a>
                    @endif
                    @if(!empty($siteSettings['social_whatsapp']))
                        <a href="{{ $siteSettings['social_whatsapp'] }}" target="_blank" rel="noopener" aria-label="WhatsApp" class="hover:text-[#FFB07C] transition">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5.1-1.3A10 10 0 1012 2zm5.5 14.3c-.2.6-1.4 1.2-1.9 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8 0-1.3.7-2 1-2.2.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.4.2.5.7 1.8.8 1.9.1.1.1.3 0 .4-.1.2-.1.3-.3.4l-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.5 1.5.3.1.5.1.6-.1.2-.2.7-.8.9-1.1.2-.3.4-.2.6-.1.2.1 1.6.7 1.8.9.3.1.4.2.5.3.1.2.1.7-.1 1.3z"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         02. ELEVATED WHITE STATS BAR
         ========================================================= -->
    @if(!empty($extra['stats']))
        <section class="relative z-20 bg-[#F4F8FC] py-10 sm:py-12 px-5 sm:px-10 border-b border-[#0B2545]/10">
            <div class="max-w-[1220px] mx-auto bg-white shadow-[0_22px_50px_-18px_rgba(11,37,69,0.22)] border border-[#0B2545]/10 overflow-hidden ep-reveal-scale">
                <div class="h-[3px] w-full bg-gradient-to-r from-[#007BFF] via-[#3B9BFF] to-[#FF6600]"></div>
                <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#0B2545]/10">
                    @foreach($extra['stats'] as $idx => $stat)
                        <div class="group px-6 py-8 text-center transition-colors duration-300 hover:bg-[#F4F8FC]">
                            <div class="font-display text-3xl sm:text-[44px] font-extrabold tracking-[-0.03em] tabular-nums {{ $idx % 2 === 0 ? 'text-[#007BFF]' : 'text-[#0B2545]' }} group-hover:scale-105 transition-transform duration-300" data-ep-count="{{ $stat['value'] ?? '' }}">
                                {{ $stat['value'] ?? '' }}
                            </div>
                            <div class="mt-2 font-mono-label text-[11px] uppercase tracking-[0.1em] text-[#52647A]">{{ $stat['label'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- =========================================================
         03. ABOUT / WHO WE ARE INTRO BAND
         ========================================================= -->
    <section id="epAboutSection" class="py-24 sm:py-28 bg-white overflow-hidden">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-14 items-center">
            <div class="lg:col-span-6 ep-reveal-left relative">
                <div class="ep-dot-accent hidden sm:block absolute -top-6 -left-6 w-36 h-36 pointer-events-none"></div>
                <div class="hidden sm:block absolute -bottom-5 -right-5 w-44 h-44 bg-gradient-to-br from-[#007BFF]/10 to-[#FF6600]/10 pointer-events-none"></div>

                <div class="relative overflow-hidden shadow-[0_24px_55px_-16px_rgba(11,59,107,0.22)] border border-[#0B2545]/12 group bg-[#0B3B6B]">
                    @if($page?->section_1_image)
                        <img src="{{ \App\Models\SiteSetting::mediaUrl($page->section_1_image) }}" alt="{{ $page->section_1_title }}" class="w-full h-auto hw-photo">
                    @endif
                    <div class="absolute bottom-5 left-5 right-5 flex items-end justify-between gap-4">
                        <div class="px-5 py-3.5 bg-[#082C54]/92 backdrop-blur-md border border-white/15 text-white shadow-xl ep-float-badge">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#FF6600] ep-beacon"></span>
                                <div class="font-display text-2xl font-extrabold uppercase leading-none tracking-[-0.02em]">20+ Years</div>
                            </div>
                            <div class="font-mono-label text-[10.5px] uppercase tracking-[0.12em] text-white/80 mt-1.5">Trusted Since 2002</div>
                        </div>
                        <img src="{{ \App\Models\SiteSetting::mediaUrl('cms/smartnet-live/s-21.png') }}" alt="20 Years Anniversary" class="w-16 h-16 sm:w-20 sm:h-20 object-contain drop-shadow-xl">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-6 ep-reveal-right">
                <div class="inline-flex items-center gap-2.5 font-mono-label text-[11.5px] font-semibold uppercase tracking-[0.14em] text-[#FF6600]">
                    <span class="w-9 h-[2px] bg-[#FF6600]"></span>
                    <span>{{ $page?->section_1_subtitle ?: 'WHO WE ARE' }}</span>
                </div>

                <h2 class="font-display text-3xl sm:text-4xl lg:text-[46px] font-extrabold uppercase text-[#0B2545] tracking-[-0.03em] leading-[1.04]">
                    {{ $page?->section_1_title }}
                </h2>

                <div class="h-[3px] w-24 bg-gradient-to-r from-[#007BFF] to-[#FF6600]"></div>

                <p class="text-[15.5px] sm:text-[16px] text-[#3E5066] leading-[1.85] whitespace-pre-line">{{ $page?->section_1_content }}</p>

                <div class="flex flex-wrap gap-2.5 pt-1">
                    @foreach(['Vendor-Neutral Advisory', 'Turnkey Commissioning', 'Dedicated AMC Desk'] as $trust)
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-[#F4F8FC] border border-[#0B2545]/12 text-[12.5px] font-semibold text-[#0B2545]">
                            <svg class="w-3.5 h-3.5 text-[#007BFF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            {{ $trust }}
                        </span>
                    @endforeach
                </div>

                <div class="pt-3 flex flex-wrap items-center gap-4">
                    <a href="{{ route('about') }}" class="hw-btn-navy px-7 py-3.5 text-[12.5px]">
                        <span>Read More</span>
                        <span class="ep-btn-arrow">→</span>
                    </a>
                    <a href="{{ route('contact') }}" class="px-7 py-3.5 ep-btn-blue font-display text-[12.5px] font-bold uppercase tracking-[0.06em] inline-flex items-center gap-2">
                        <span>Get Quote</span>
                        <span class="ep-btn-arrow">→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         04. ROYAL SAPPHIRE "WHY CHOOSE SMARTNET INFORMATICS?" BAND
         ========================================================= -->
    <section class="relative bg-gradient-to-br from-[#082C54] via-[#0B3B6B] to-[#0E4A85] text-white py-24 sm:py-28 overflow-hidden">
        <div class="hw-grain absolute inset-0 opacity-50"></div>
        <div class="ep-orb-slow absolute top-0 right-[10%] w-96 h-96 rounded-full bg-[#3B9BFF]/18 blur-[120px] pointer-events-none"></div>
        <div class="ep-orb-slower absolute bottom-0 left-[6%] w-96 h-96 rounded-full bg-[#FF6600]/16 blur-[120px] pointer-events-none"></div>

        <div class="relative z-10 max-w-[1400px] mx-auto px-5 sm:px-10">
            <div class="max-w-3xl mb-16 ep-reveal">
                <div class="inline-flex items-center gap-2.5 font-mono-label text-[11.5px] font-semibold uppercase tracking-[0.16em] text-[#FFB07C] mb-4">
                    <span class="w-9 h-[2px] bg-[#FF6600]"></span>
                    <span>WHY SMARTNET</span>
                </div>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-[50px] font-extrabold uppercase tracking-[-0.03em] leading-[1.06] text-white">
                    Why Choose
                    <span class="text-[#7EC1FF]">Smartnet</span>
                    <span class="text-[#FF8C42]">Informatics</span>?
                </h2>
                <p class="mt-5 text-[16px] text-white/80 leading-[1.85]">
                    Established in 2002 in Kochi, Kerala, we deliver vendor-neutral consulting, turnkey system integration, and dedicated lifecycle support across Enterprise IT, Audio/Visual, Electronic Security, and Critical Power Solutions.
                </p>
            </div>

            @if(!empty($extra['pillars']))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach($extra['pillars'] as $idx => $pillar)
                        <div class="ep-spotlight-card p-8 group ep-reveal" style="transition-delay: {{ $idx * 90 }}ms">
                            <div class="flex items-center justify-between mb-6">
                                <div class="w-12 h-12 {{ $idx % 2 === 0 ? 'bg-[#007BFF] text-white' : 'bg-[#FF6600] text-white' }} font-mono-label font-bold text-sm flex items-center justify-center shadow-md">
                                    0{{ $idx + 1 }}
                                </div>
                                <svg class="w-5 h-5 text-white/35 group-hover:text-[#FFB07C] transition-all duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M7 7h10v10"/></svg>
                            </div>

                            <h3 class="font-display text-[22px] font-extrabold uppercase tracking-[-0.015em] text-white group-hover:text-[#FFB07C] transition-colors duration-300">
                                {{ $pillar['title'] ?? '' }}
                            </h3>
                            <p class="mt-3 text-[14.5px] text-white/75 leading-[1.75]">
                                {{ $pillar['description'] ?? '' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- =========================================================
         05. OUR SERVICES GRID (Icons + Badges + Real Images)
         ========================================================= -->
    <section class="py-24 sm:py-28 bg-[#F4F8FC]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14 ep-reveal">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2.5 font-mono-label text-[11.5px] font-semibold uppercase tracking-[0.16em] text-[#007BFF] mb-3">
                        <span class="w-9 h-[2px] bg-[#007BFF]"></span>
                        <span>OUR SERVICES</span>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold uppercase text-[#0B2545] tracking-[-0.03em] leading-[1.06]">
                        {{ $extra['services_heading'] ?? 'Integrated Technology Solutions' }}
                    </h2>
                    <p class="mt-3 text-[15.5px] text-[#52647A] leading-relaxed">
                        {{ $extra['services_subheading'] ?? 'Explore our core enterprise IT, Audio/Visual, Electronic Security, and critical power solutions.' }}
                    </p>
                </div>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2.5 px-7 py-3.5 ep-btn-orange font-display text-[12.5px] font-bold uppercase tracking-[0.06em] shrink-0">
                    <span>All Services</span>
                    <svg class="w-4 h-4 ep-btn-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($services as $index => $service)
                    <a href="{{ route('services.show', $service->slug) }}" class="group hw-card overflow-hidden flex flex-col ep-reveal" style="transition-delay: {{ ($index % 3) * 80 }}ms">
                        <div class="aspect-[16/10] bg-[#0B3B6B] relative overflow-hidden">
                            @if($service->card_image)
                                <img src="{{ \App\Models\SiteSetting::mediaUrl($service->card_image) }}" alt="{{ $service->title }}" class="w-full h-full object-cover hw-photo">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-[#082C54]/72 via-[#082C54]/10 to-transparent"></div>
                            @if($service->badge)
                                <span class="absolute top-4 right-4 px-3 py-1 bg-[#FF6600] text-white font-mono-label text-[10px] font-semibold uppercase tracking-[0.08em] shadow-md">
                                    {{ $service->badge }}
                                </span>
                            @endif
                            <div class="absolute bottom-4 left-4 w-12 h-12 bg-white text-[#007BFF] shadow-lg flex items-center justify-center group-hover:bg-[#007BFF] group-hover:text-white group-hover:-rotate-3 group-hover:scale-105 transition-all duration-300">
                                <x-service-icon :name="$service->icon" class="w-5 h-5" />
                            </div>
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                            <div>
                                @if($service->category)
                                    <div class="font-mono-label text-[10.5px] font-semibold uppercase tracking-[0.12em] text-[#FF6600] mb-2">{{ $service->category }}</div>
                                @endif
                                <h3 class="font-display text-[20px] font-extrabold uppercase tracking-[-0.015em] text-[#0B2545] group-hover:text-[#007BFF] transition-colors duration-250">{{ $service->title }}</h3>
                                <p class="mt-2.5 text-[14.2px] text-[#52647A] leading-[1.7] line-clamp-3">{{ $service->short_description }}</p>
                            </div>

                            <div class="pt-4 border-t border-[#0B2545]/10 flex items-center justify-between text-[13px] font-display font-bold uppercase tracking-[0.08em] text-[#0B3B6B] group-hover:text-[#007BFF] transition-colors">
                                <span>Learn More</span>
                                <span class="w-9 h-9 bg-[#F4F8FC] group-hover:bg-[#FF6600] group-hover:text-white flex items-center justify-center transition-all duration-300">
                                    <svg class="w-4 h-4 ep-btn-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================
         06. DASHED-DIVIDER TECHNOLOGY ALLIANCES & SECTORS MARQUEE
         ========================================================= -->
    <section class="py-20 bg-white border-y border-[#0B2545]/10 overflow-hidden">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-10 ep-reveal">
            <div class="flex items-center gap-4 mb-10">
                <span class="flex-1 border-t border-dashed border-[#0B3B6B]/25"></span>
                <h2 class="font-display text-[15px] sm:text-[17px] font-extrabold uppercase tracking-[0.14em] text-[#0B2545] shrink-0">
                    Technology <span class="text-[#007BFF]">Alliances</span> &amp; <span class="text-[#FF6600]">Partners</span>
                </h2>
                <span class="flex-1 border-t border-dashed border-[#0B3B6B]/25"></span>
            </div>

            <div class="ep-marquee-wrap overflow-hidden py-2">
                <div class="ep-marquee-track items-center gap-6">
                    @foreach(array_merge($partnerMarks, $partnerMarks) as $partner)
                        <div class="flex items-center gap-3 shrink-0 px-6 py-3.5 bg-[#F4F8FC] border border-[#0B2545]/10 text-[#0B3B6B] hover:border-[#007BFF] hover:bg-white hover:text-[#007BFF] hover:shadow-[0_12px_28px_-14px_rgba(11,59,107,0.25)] transition-all duration-300 cursor-default">
                            {!! $partner['svg'] !!}
                            <span class="font-display text-lg sm:text-xl font-extrabold uppercase tracking-[0.04em] whitespace-nowrap">
                                {{ $partner['name'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-9 flex flex-wrap items-center justify-center gap-2.5 text-[12.5px] font-medium text-[#3E5066]">
                <span class="font-mono-label text-[11px] font-semibold uppercase tracking-[0.12em] text-[#0B2545] mr-1.5">Sectors:</span>
                @foreach($sectors as $sector)
                    <span class="px-4 py-1.5 bg-[#F4F8FC] border border-[#0B2545]/12 text-[#0B2545] hover:border-[#FF6600]/60 hover:bg-[#FFF6F0] hover:text-[#CC5200] transition-colors duration-250">
                        {{ $sector }}
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================
         07. OUR PROJECTS / GALLERY SHOWCASE
         ========================================================= -->
    @if($galleryItems->isNotEmpty())
        <section class="py-24 sm:py-28 bg-white">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14 ep-reveal">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2.5 font-mono-label text-[11.5px] font-semibold uppercase tracking-[0.16em] text-[#FF6600] mb-3">
                            <span class="w-9 h-[2px] bg-[#FF6600]"></span>
                            <span>{{ $page?->section_2_subtitle ?: 'OUR PROJECTS' }}</span>
                        </div>
                        <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold uppercase text-[#0B2545] tracking-[-0.03em] leading-[1.06]">{{ $page?->section_2_title }}</h2>
                        <p class="mt-3 text-[15.5px] text-[#52647A] leading-relaxed">{{ $page?->section_2_content }}</p>
                    </div>
                    <a href="{{ route('gallery') }}" class="hw-btn-navy px-7 py-3.5 text-[12.5px] shrink-0">
                        <span>View Gallery</span>
                        <span class="ep-btn-arrow">→</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($galleryItems as $idx => $item)
                        <a href="{{ route('gallery') }}" class="group hw-card overflow-hidden flex flex-col ep-reveal" style="transition-delay: {{ ($idx % 3) * 80 }}ms">
                            <div class="aspect-[16/10] bg-[#0B3B6B] relative overflow-hidden">
                                <img src="{{ \App\Models\SiteSetting::mediaUrl($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" class="w-full h-full object-cover hw-photo">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#082C54]/65 via-transparent to-transparent opacity-80 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <span class="absolute top-4 left-4 px-3 py-1 bg-[#007BFF] text-white font-mono-label text-[10px] font-semibold uppercase tracking-[0.1em]">
                                    {{ $item->category }}
                                </span>
                            </div>
                            <div class="p-5 flex items-center justify-between gap-3">
                                <h3 class="font-display text-[17px] font-extrabold uppercase tracking-[-0.01em] text-[#0B2545] group-hover:text-[#007BFF] transition-colors truncate">{{ $item->title }}</h3>
                                <span class="w-8 h-8 bg-[#F4F8FC] group-hover:bg-[#FF6600] text-[#FF6600] group-hover:text-white flex items-center justify-center shrink-0 transition-all duration-300">
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M7 7h10v10"/></svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- =========================================================
         08. REVIEWS & TESTIMONIALS CAROUSEL
         ========================================================= -->
    @if($testimonials->isNotEmpty())
        <section class="py-24 sm:py-28 ep-map-bg border-t border-[#0B2545]/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5 mb-12 ep-reveal">
                    <div>
                        <div class="inline-flex items-center gap-2.5 font-mono-label text-[11.5px] font-semibold uppercase tracking-[0.16em] text-[#007BFF] mb-3">
                            <span class="w-9 h-[2px] bg-[#007BFF]"></span>
                            <span>REVIEWS &amp; TESTIMONIALS</span>
                        </div>
                        <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold uppercase text-[#0B2545] tracking-[-0.03em] leading-[1.06]">What Our Clients Say</h2>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="epTestPrev" class="w-11 h-11 bg-white border border-[#0B3B6B] hover:bg-[#0B3B6B] hover:text-white text-[#0B3B6B] flex items-center justify-center transition-all duration-250 cursor-pointer" aria-label="Previous review">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" id="epTestNext" class="w-11 h-11 bg-white border border-[#0B3B6B] hover:bg-[#FF6600] hover:border-[#FF6600] hover:text-white text-[#0B3B6B] flex items-center justify-center transition-all duration-250 cursor-pointer" aria-label="Next review">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>

                <div id="epTestTrack" class="no-scrollbar flex gap-6 overflow-x-auto scroll-smooth pb-4 snap-x snap-mandatory ep-reveal">
                    @foreach($testimonials as $t)
                        @php
                            $initials = collect(explode(' ', trim($t->client_name ?? 'C')))->filter()->take(2)->map(fn ($w) => strtoupper(substr($w, 0, 1)))->implode('');
                        @endphp
                        <div class="relative min-w-[85%] sm:min-w-[46%] lg:min-w-[32%] snap-start hw-card p-8 flex flex-col justify-between">
                            <span class="absolute top-5 right-6 font-display text-6xl font-extrabold leading-none text-[#007BFF]/10 select-none" aria-hidden="true">“</span>
                            <div>
                                <div class="flex items-center gap-1 text-[#FF6600] mb-5">
                                    @for($star = 0; $star < min(5, $t->rating); $star++)
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <p class="relative text-[15px] text-[#22344B] leading-[1.78]">“{{ $t->quote }}”</p>
                            </div>
                            <div class="mt-7 pt-5 border-t border-[#0B2545]/10 flex items-center gap-3.5">
                                <div class="w-10 h-10 bg-gradient-to-br from-[#007BFF] to-[#0B3B6B] text-white font-display font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $initials }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-display text-[15px] font-extrabold uppercase text-[#0B2545] truncate">{{ $t->client_name }}</div>
                                    <div class="font-mono-label text-[11px] uppercase tracking-[0.06em] text-[#007BFF] truncate">{{ $t->client_role }}{{ $t->company_name ? ' · ' . $t->company_name : '' }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const heroSection = document.getElementById('epHeroSection');
        const slides = document.querySelectorAll('[data-ep-slide]');
        const dots = document.querySelectorAll('[data-ep-dot]');
        const SLIDE_DURATION = 6500;
        let current = 0;
        let timer = null;
        let paused = false;
        let slideStartedAt = Date.now();
        let remaining = SLIDE_DURATION;

        requestAnimationFrame(() => {
            heroSection?.classList.add('hw-hero-loaded');
        });

        const restartDotAnimation = (dot) => {
            const fill = dot.querySelector('.ep-dot-fill');
            if (!fill) return;
            fill.style.animation = 'none';
            void fill.offsetWidth;
            fill.style.animation = '';
        };

        const scheduleNext = (delay) => {
            clearTimeout(timer);
            if (slides.length <= 1 || paused || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            slideStartedAt = Date.now();
            remaining = delay;
            timer = setTimeout(() => showSlide(current + 1), delay);
        };

        const showSlide = (i) => {
            if (!slides.length) return;
            current = (i + slides.length) % slides.length;
            slides.forEach((s, idx) => s.classList.toggle('is-active', idx === current));
            dots.forEach((d, idx) => {
                const active = idx === current;
                d.classList.toggle('is-active', active);
                if (active) restartDotAnimation(d);
            });
            remaining = SLIDE_DURATION;
            slideStartedAt = Date.now();
            scheduleNext(SLIDE_DURATION);
        };

        document.getElementById('epHeroPrev')?.addEventListener('click', () => showSlide(current - 1));
        document.getElementById('epHeroNext')?.addEventListener('click', () => showSlide(current + 1));
        dots.forEach((d) => d.addEventListener('click', () => showSlide(parseInt(d.dataset.epDot, 10))));

        heroSection?.addEventListener('mouseenter', () => {
            if (paused) return;
            paused = true;
            clearTimeout(timer);
            remaining = Math.max(250, remaining - (Date.now() - slideStartedAt));
            heroSection.classList.add('ep-hero-paused');
        });
        heroSection?.addEventListener('mouseleave', () => {
            if (!paused) return;
            paused = false;
            heroSection.classList.remove('ep-hero-paused');
            scheduleNext(remaining);
        });

        let touchStartX = 0;
        heroSection?.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0]?.screenX || 0;
        }, { passive: true });
        heroSection?.addEventListener('touchend', (e) => {
            const diff = (e.changedTouches[0]?.screenX || 0) - touchStartX;
            if (Math.abs(diff) > 50) {
                showSlide(diff < 0 ? current + 1 : current - 1);
            }
        }, { passive: true });

        scheduleNext(SLIDE_DURATION);

        const track = document.getElementById('epTestTrack');
        document.getElementById('epTestPrev')?.addEventListener('click', () => track?.scrollBy({ left: -380, behavior: 'smooth' }));
        document.getElementById('epTestNext')?.addEventListener('click', () => track?.scrollBy({ left: 380, behavior: 'smooth' }));
    });
</script>
@endpush
