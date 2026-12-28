@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: ($siteSettings['meta_default_title'] ?? 'Smartnet Informatics'))
@section('meta_description', $page?->meta_description ?: ($siteSettings['meta_default_description'] ?? ''))

@section('content')
    @php
        $extra = $page?->extra_data ?? [];
        $heroSlides = [
            [
                'badge' => $page?->hero_badge ?: 'EST. 2002 // KOCHI, INDIA',
                'title_blue' => 'Smartnet',
                'title_orange' => 'Informatics',
                'title_rest' => 'Powering Enterprise Technology.',
                'subtitle' => $page?->hero_subtitle ?: 'Your trusted integration partner for Information Technology, Audio/Visual, Electronic Security & Power Solutions.',
                'image' => $page?->hero_image,
                'cta_text' => $page?->hero_cta_text ?: 'Our Services',
                'cta_url' => $page?->hero_cta_url ?: route('services'),
            ],
            [
                'badge' => 'IT INFRASTRUCTURE & DATA CENTERS',
                'title_blue' => 'Enterprise',
                'title_orange' => 'Networking',
                'title_rest' => '& Cloud Computing.',
                'subtitle' => 'ANSI/TIA-942 aligned data centers, multi-cloud platforms (AWS, Azure, Google Cloud), and high-availability wired & wireless networks.',
                'image' => $services->first()?->hero_image ?: $page?->hero_image,
                'cta_text' => 'Explore Solutions',
                'cta_url' => route('services'),
            ],
            [
                'badge' => 'SMART SPACES & PROTECTION',
                'title_blue' => 'Audio/Visual',
                'title_orange' => '& Security',
                'title_rest' => 'Integration.',
                'subtitle' => 'Boardrooms, auditoriums, video conferencing, ANPR surveillance, biometric access control, boom barriers, and Online UPS power backup.',
                'image' => $page?->section_1_image ?: $page?->hero_image,
                'cta_text' => 'View Projects',
                'cta_url' => route('gallery'),
            ],
        ];
    @endphp

    <!-- =========================================================
         01. FULL-WIDTH HERO BANNER CAROUSEL (Electrapower Style)
         ========================================================= -->
    <section class="relative bg-[#1C1C1C] text-white h-[520px] sm:h-[580px] lg:h-[640px] overflow-hidden">
        @foreach($heroSlides as $sIdx => $slide)
            <div data-ep-slide="{{ $sIdx }}" class="ep-slide {{ $sIdx === 0 ? 'is-active' : '' }} absolute inset-0">
                @if(!empty($slide['image']))
                    <img src="{{ \App\Models\SiteSetting::mediaUrl($slide['image']) }}" alt="{{ $slide['title_blue'] }} {{ $slide['title_orange'] }}" class="absolute inset-0 w-full h-full object-cover opacity-30">
                @endif
                <div class="absolute inset-0 bg-gradient-to-r from-[#141414]/95 via-[#1C1C1C]/82 to-[#034470]/45"></div>

                <div class="relative z-10 max-w-[1360px] mx-auto px-4 sm:px-8 h-full flex items-center pb-14">
                    <div class="max-w-3xl space-y-5">
                        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-[11px] font-semibold uppercase tracking-[0.12em] text-white/90">
                            <span class="w-2 h-2 rounded-full bg-[#FF6600]"></span>
                            {{ $slide['badge'] }}
                        </span>

                        <h1 class="text-3xl sm:text-5xl lg:text-[56px] font-bold tracking-tight leading-[1.1] text-white">
                            @if($sIdx === 0 && !empty($page?->hero_title) && strtoupper(trim($page->hero_title)) !== 'SMARTNET INFORMATICS')
                                {{ $page->hero_title }}
                            @else
                                <span class="text-[#3B9BFF]">{{ $slide['title_blue'] }}</span>
                                <span class="text-[#FF6600]">{{ $slide['title_orange'] }}</span>
                                <br class="hidden sm:block">
                                <span>{{ $slide['title_rest'] }}</span>
                            @endif
                        </h1>

                        <p class="text-[15px] sm:text-[17px] text-[#E0E0E0] leading-relaxed max-w-2xl">
                            {{ $slide['subtitle'] }}
                        </p>

                        <div class="pt-3 flex flex-wrap items-center gap-3.5">
                            <a href="{{ $slide['cta_url'] }}" class="inline-flex items-center gap-2 px-7 py-3.5 ep-btn-pill text-[13.5px] font-semibold uppercase tracking-[0.04em]">
                                <span>{{ $slide['cta_text'] }}</span>
                                <span>→</span>
                            </a>
                            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-7 py-3.5 ep-btn-orange text-[13.5px] font-semibold uppercase tracking-[0.04em]">
                                <span>Contact Us</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Prev / Next Arrows -->
        <button type="button" id="epHeroPrev" class="hidden sm:flex absolute left-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/40 hover:bg-[#FF6600] text-white items-center justify-center transition cursor-pointer" aria-label="Previous slide">
            ‹
        </button>
        <button type="button" id="epHeroNext" class="hidden sm:flex absolute right-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/40 hover:bg-[#FF6600] text-white items-center justify-center transition cursor-pointer" aria-label="Next slide">
            ›
        </button>

        <!-- Slide Dots -->
        <div class="absolute bottom-20 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2.5">
            @foreach($heroSlides as $dIdx => $_)
                <button type="button" data-ep-dot="{{ $dIdx }}" class="h-2.5 rounded-full transition-all cursor-pointer {{ $dIdx === 0 ? 'w-8 bg-[#FF6600]' : 'w-2.5 bg-white/45 hover:bg-white' }}" aria-label="Slide {{ $dIdx + 1 }}"></button>
            @endforeach
        </div>
    </section>

    <!-- =========================================================
         02. OVERLAPPING FLOATING WHITE STATS BAR (Electrapower Style)
         ========================================================= -->
    @if(!empty($extra['stats']))
        <section class="relative z-20 -mt-14 px-4 sm:px-8">
            <div class="max-w-[1160px] mx-auto bg-white rounded-xl shadow-[0_12px_34px_rgba(0,0,0,0.12)] border border-[#ECECEC] grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#E0E0E0] ep-reveal">
                @foreach($extra['stats'] as $idx => $stat)
                    <div class="px-6 py-7 text-center">
                        <div class="text-3xl sm:text-[38px] font-semibold tracking-tight text-[#007BFF]" data-ep-count="{{ $stat['value'] ?? '' }}">
                            {{ $stat['value'] ?? '' }}
                        </div>
                        <div class="mt-1.5 text-[13.5px] font-medium text-[#333333]">{{ $stat['label'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- =========================================================
         03. ABOUT / WHO WE ARE INTRO BAND
         ========================================================= -->
    <section class="py-20 sm:py-24 bg-white">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 ep-reveal">
                <div class="relative rounded-2xl overflow-hidden shadow-[0_16px_40px_rgba(0,0,0,0.12)] border border-[#ECECEC] group">
                    @if($page?->section_1_image)
                        <img src="{{ \App\Models\SiteSetting::mediaUrl($page->section_1_image) }}" alt="{{ $page->section_1_title }}" class="w-full h-auto ep-img-zoom">
                    @endif
                    <div class="absolute bottom-5 left-5 px-5 py-3 rounded-xl bg-[#1468A1] text-white shadow-lg">
                        <div class="text-2xl font-bold leading-none">20+ Years</div>
                        <div class="text-[11px] uppercase tracking-wider text-white/85 mt-1">Trusted Since 2002</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5 ep-reveal">
                <div class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.12em] text-[#FF6600]">
                    <span class="w-8 h-[2px] bg-[#FF6600]"></span>
                    <span>{{ $page?->section_1_subtitle ?: 'WHO WE ARE' }}</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#1C1C1C] tracking-tight leading-[1.15]">
                    {{ $page?->section_1_title }}
                </h2>
                <hr class="border-[#E0E0E0]">
                <p class="text-[15.5px] text-[#4A4A4A] leading-[1.85] whitespace-pre-line">{{ $page?->section_1_content }}</p>
                <div class="pt-3 flex flex-wrap items-center gap-4">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 px-7 py-3 ep-btn-pill text-[13.5px] font-semibold uppercase tracking-[0.04em]">
                        <span>Read More</span>
                        <span>→</span>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-7 py-3 ep-btn-blue text-[13.5px] font-semibold uppercase tracking-[0.04em]">
                        <span>Get Quote</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         04. SIGNATURE DARK "WHY CHOOSE SMARTNET INFORMATICS?" BAND
         Matches Electrapower's #1C1C1C blue + orange heading style
         ========================================================= -->
    <section class="relative bg-[#1C1C1C] text-white py-20 sm:py-24 overflow-hidden">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
            <div class="max-w-3xl mb-14 ep-reveal">
                <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-medium tracking-tight leading-[1.18] text-white">
                    Why Choose
                    <span class="text-[#007BFF] font-bold">Smartnet</span>
                    <span class="text-[#FF6600] font-bold">Informatics</span>?
                </h2>
                <p class="mt-5 text-[15.5px] text-[#CCCCCC] leading-[1.9]">
                    Established in 2002 in Kochi, Kerala, we deliver vendor-neutral consulting, turnkey system integration, and dedicated lifecycle support across Enterprise IT, Audio/Visual, Electronic Security, and Critical Power Solutions.
                </p>
            </div>

            @if(!empty($extra['pillars']))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-7 ep-reveal">
                    @foreach($extra['pillars'] as $idx => $pillar)
                        <div class="rounded-xl bg-[#262626] border border-white/10 p-7 hover:border-[#FF6600]/60 transition group">
                            <div class="w-12 h-12 rounded-lg {{ $idx % 2 === 0 ? 'bg-[#007BFF]' : 'bg-[#FF6600]' }} text-white font-bold text-base flex items-center justify-center mb-5 shadow-md">
                                0{{ $idx + 1 }}
                            </div>
                            <h3 class="text-xl font-semibold text-white group-hover:text-[#FF7F45] transition">{{ $pillar['title'] ?? '' }}</h3>
                            <p class="mt-2.5 text-[14.5px] text-[#C2C2C2] leading-relaxed">{{ $pillar['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- =========================================================
         05. OUR SERVICES GRID (Crisp White Cards + Blue/Orange Accent)
         ========================================================= -->
    <section class="py-20 sm:py-24 bg-[#F7F7F7]">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 ep-reveal">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.12em] text-[#007BFF] mb-2">
                        <span class="w-8 h-[2px] bg-[#007BFF]"></span>
                        <span>OUR SERVICES</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-[#1C1C1C] tracking-tight">
                        {{ $extra['services_heading'] ?? 'Integrated Technology Solutions' }}
                    </h2>
                    <p class="mt-2.5 text-[15px] text-[#555555]">
                        {{ $extra['services_subheading'] ?? 'Explore our core enterprise IT, Audio/Visual, Electronic Security, and critical power solutions.' }}
                    </p>
                </div>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-6 py-3 ep-btn-orange text-[13px] font-semibold uppercase tracking-[0.04em] shrink-0">
                    <span>All Services</span>
                    <span>→</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($services as $index => $service)
                    <a href="{{ route('services.show', $service->slug) }}" class="group ep-card ep-card-hover overflow-hidden flex flex-col ep-reveal" style="transition-delay: {{ ($index % 3) * 55 }}ms">
                        <div class="h-52 bg-[#1C1C1C] relative overflow-hidden">
                            @if($service->card_image)
                                <img src="{{ \App\Models\SiteSetting::mediaUrl($service->card_image) }}" alt="{{ $service->title }}" class="w-full h-full object-cover ep-img-zoom">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            @if($service->badge)
                                <span class="absolute top-4 right-4 px-3 py-1 rounded-full bg-[#FF6600] text-white text-[10.5px] font-semibold uppercase tracking-wide shadow">
                                    {{ $service->badge }}
                                </span>
                            @endif
                            <div class="absolute bottom-4 left-4 w-11 h-11 rounded-lg bg-white text-[#007BFF] shadow-md flex items-center justify-center group-hover:bg-[#007BFF] group-hover:text-white transition">
                                <x-service-icon :name="$service->icon" class="w-5 h-5" />
                            </div>
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                            <div>
                                @if($service->category)
                                    <div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#FF6600] mb-1.5">{{ $service->category }}</div>
                                @endif
                                <h3 class="text-[19px] font-bold text-[#1C1C1C] group-hover:text-[#007BFF] transition">{{ $service->title }}</h3>
                                <p class="mt-2 text-[14px] text-[#555555] leading-relaxed line-clamp-3">{{ $service->short_description }}</p>
                            </div>

                            <div class="pt-4 border-t border-[#EFEFEF] flex items-center justify-between text-[13px] font-semibold text-[#007BFF]">
                                <span>Learn More</span>
                                <span class="w-8 h-8 rounded-full bg-[#F2F2F2] group-hover:bg-[#FF6600] group-hover:text-white flex items-center justify-center transition">→</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================
         06. DASHED-DIVIDER "OUR CLIENTS & ALLIANCES" (Electrapower Style)
         ========================================================= -->
    <section class="py-16 bg-white border-y border-[#EFEFEF]">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8 ep-reveal">
            <div class="flex items-center gap-4 mb-10">
                <span class="flex-1 border-t border-dashed border-[#B6B6B6]"></span>
                <h2 class="text-[16px] sm:text-[18px] font-bold uppercase tracking-[0.12em] text-[#1C1C1C] shrink-0">
                    Technology <span class="text-[#007BFF]">Alliances</span> &amp; <span class="text-[#FF6600]">Partners</span>
                </h2>
                <span class="flex-1 border-t border-dashed border-[#B6B6B6]"></span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4">
                @foreach(['Microsoft', 'Google Cloud', 'AWS', 'VMware', 'Dell', 'Check Point', 'Arcserve', 'SAP'] as $partner)
                    <div class="rounded-lg bg-[#F7F7F7] border border-[#E5E5E5] px-4 py-5 text-center font-bold text-[12.5px] uppercase tracking-wide text-[#3A3A3A] hover:border-[#007BFF] hover:text-[#007BFF] hover:bg-white transition">
                        {{ $partner }}
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-2.5 text-[12px] font-medium text-[#555555]">
                <span class="text-[#1C1C1C] font-bold uppercase tracking-wider mr-1">Sectors:</span>
                @foreach(['Enterprise', 'Public Sector', 'Banking & Finance', 'Retail', 'Healthcare', 'Education', 'Manufacturing', 'Hospitality'] as $sector)
                    <span class="px-3.5 py-1 rounded-full bg-[#F2F2F2] text-[#333333]">{{ $sector }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================
         07. OUR PROJECTS / GALLERY SHOWCASE
         ========================================================= -->
    @if($galleryItems->isNotEmpty())
        <section class="py-20 sm:py-24 bg-white">
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 ep-reveal">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.12em] text-[#FF6600] mb-2">
                            <span class="w-8 h-[2px] bg-[#FF6600]"></span>
                            <span>{{ $page?->section_2_subtitle ?: 'OUR PROJECTS' }}</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-bold text-[#1C1C1C] tracking-tight">{{ $page?->section_2_title }}</h2>
                        <p class="mt-2.5 text-[15px] text-[#555555]">{{ $page?->section_2_content }}</p>
                    </div>
                    <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 px-6 py-3 ep-btn-pill text-[13px] font-semibold uppercase tracking-[0.04em] shrink-0">
                        <span>View Gallery</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($galleryItems as $idx => $item)
                        <a href="{{ route('gallery') }}" class="group ep-card ep-card-hover overflow-hidden flex flex-col ep-reveal" style="transition-delay: {{ ($idx % 3) * 55 }}ms">
                            <div class="aspect-[16/10] bg-[#1C1C1C] relative overflow-hidden">
                                <img src="{{ \App\Models\SiteSetting::mediaUrl($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" class="w-full h-full object-cover ep-img-zoom">
                                <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#007BFF] text-white text-[10.5px] font-semibold uppercase">{{ $item->category }}</span>
                            </div>
                            <div class="p-5 flex items-center justify-between gap-3">
                                <h3 class="text-[16px] font-semibold text-[#1C1C1C] group-hover:text-[#007BFF] transition truncate">{{ $item->title }}</h3>
                                <span class="text-[#FF6600] font-bold">↗</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- =========================================================
         08. REVIEWS & TESTIMONIALS CAROUSEL (Electrapower Style)
         ========================================================= -->
    @if($testimonials->isNotEmpty())
        <section class="py-20 sm:py-24 ep-map-bg border-t border-[#E5E5E5]">
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5 mb-10 ep-reveal">
                    <div>
                        <div class="text-[12px] font-bold uppercase tracking-[0.14em] text-[#007BFF] mb-2">REVIEWS &amp; TESTIMONIALS</div>
                        <h2 class="text-3xl sm:text-4xl font-bold text-[#1C1C1C] tracking-tight">What Our Clients Say</h2>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="epTestPrev" class="w-10 h-10 rounded-full bg-white border border-[#DCDCDC] hover:border-[#007BFF] hover:text-[#007BFF] flex items-center justify-center shadow-sm transition cursor-pointer" aria-label="Previous review">←</button>
                        <button type="button" id="epTestNext" class="w-10 h-10 rounded-full bg-white border border-[#DCDCDC] hover:border-[#FF6600] hover:text-[#FF6600] flex items-center justify-center shadow-sm transition cursor-pointer" aria-label="Next review">→</button>
                    </div>
                </div>

                <div id="epTestTrack" class="flex gap-6 overflow-x-auto scroll-smooth pb-3 snap-x snap-mandatory ep-reveal">
                    @foreach($testimonials as $t)
                        <div class="min-w-[85%] sm:min-w-[46%] lg:min-w-[32%] snap-start ep-card p-7 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-1 text-[#FF6600] mb-4">
                                    @for($star = 0; $star < min(5, $t->rating); $star++)
                                        <span>★</span>
                                    @endfor
                                </div>
                                <p class="text-[14.5px] text-[#4A4A4A] leading-relaxed">“{{ $t->quote }}”</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-[#EFEFEF]">
                                <div class="text-[15px] font-bold text-[#1C1C1C]">{{ $t->client_name }}</div>
                                <div class="text-[12.5px] font-medium text-[#007BFF] mt-0.5">{{ $t->client_role }}{{ $t->company_name ? ' · ' . $t->company_name : '' }}</div>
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
        // Hero Banner Carousel
        const slides = document.querySelectorAll('[data-ep-slide]');
        const dots = document.querySelectorAll('[data-ep-dot]');
        let current = 0;
        let timer = null;

        const showSlide = (i) => {
            if (!slides.length) return;
            current = (i + slides.length) % slides.length;
            slides.forEach((s, idx) => s.classList.toggle('is-active', idx === current));
            dots.forEach((d, idx) => {
                d.className = idx === current
                    ? 'h-2.5 w-8 rounded-full bg-[#FF6600] transition-all cursor-pointer'
                    : 'h-2.5 w-2.5 rounded-full bg-white/45 hover:bg-white transition-all cursor-pointer';
            });
        };

        const startAuto = () => {
            clearInterval(timer);
            if (slides.length > 1) timer = setInterval(() => showSlide(current + 1), 5000);
        };

        document.getElementById('epHeroPrev')?.addEventListener('click', () => { showSlide(current - 1); startAuto(); });
        document.getElementById('epHeroNext')?.addEventListener('click', () => { showSlide(current + 1); startAuto(); });
        dots.forEach((d) => d.addEventListener('click', () => { showSlide(parseInt(d.dataset.epDot, 10)); startAuto(); }));
        startAuto();

        // Testimonial Horizontal Scroll Buttons
        const track = document.getElementById('epTestTrack');
        document.getElementById('epTestPrev')?.addEventListener('click', () => track?.scrollBy({ left: -380, behavior: 'smooth' }));
        document.getElementById('epTestNext')?.addEventListener('click', () => track?.scrollBy({ left: 380, behavior: 'smooth' }));
    });
</script>
@endpush
