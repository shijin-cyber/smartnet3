@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: 'About Us — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics'))
@section('meta_description', $page?->meta_description ?: '')

@section('content')
    @php $extra = $page?->extra_data ?? []; @endphp

    <!-- Hero -->
    <section class="relative bg-[#1C1C1C] text-white py-16 sm:py-24 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-[#141414] via-[#1C1C1C]/92 to-[#034470]/50 pointer-events-none"></div>
        <div class="relative max-w-[1360px] mx-auto px-4 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-5">
                @if($page?->hero_badge)
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/20 text-[11px] font-semibold uppercase tracking-[0.12em] text-[#FF7F45]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FF6600]"></span>
                        {{ $page->hero_badge }}
                    </span>
                @endif
                <h1 class="text-4xl sm:text-5xl font-bold tracking-tight leading-[1.1]">
                    {{ $page?->hero_title }}
                </h1>
                <p class="text-[16px] text-[#D4D4D4] leading-relaxed max-w-2xl">{{ $page?->hero_subtitle }}</p>
            </div>
            <div class="lg:col-span-5">
                @if($page?->hero_image)
                    <div class="rounded-2xl overflow-hidden shadow-2xl border border-white/15 group">
                        <img src="{{ \App\Models\SiteSetting::mediaUrl($page->hero_image) }}" alt="{{ $page->title }}" class="w-full h-auto ep-img-zoom">
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Story & Mission/Vision -->
    <section class="py-20 bg-white">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-6 space-y-5 ep-reveal">
                <div class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.12em] text-[#007BFF]">
                    <span class="w-8 h-[2px] bg-[#007BFF]"></span>
                    <span>{{ $page?->section_1_subtitle ?: 'OUR STORY' }}</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#1C1C1C] tracking-tight">{{ $page?->section_1_title }}</h2>
                <hr class="border-[#E5E5E5]">
                <div class="text-[15px] text-[#4A4A4A] leading-[1.85] whitespace-pre-line">{{ $page?->section_1_content }}</div>
            </div>
            <div class="lg:col-span-6 space-y-6 ep-reveal">
                @if(!empty($extra['mission']))
                    <div class="ep-card p-8 border-l-4 border-l-[#007BFF]">
                        <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#007BFF]">Our Mission</span>
                        <p class="mt-3 text-[16px] text-[#333333] leading-relaxed">{{ $extra['mission'] }}</p>
                    </div>
                @endif
                @if(!empty($extra['vision']))
                    <div class="rounded-xl bg-[#1C1C1C] text-white p-8 border-l-4 border-l-[#FF6600] shadow-lg">
                        <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#FF7F45]">Our Vision</span>
                        <p class="mt-3 text-[16px] text-[#E5E5E5] leading-relaxed">{{ $extra['vision'] }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Core Values -->
    @if(!empty($extra['values']))
        <section class="py-20 bg-[#F7F7F7] border-y border-[#EAEAEA]">
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
                <div class="max-w-2xl mb-12 ep-reveal">
                    <div class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.12em] text-[#FF6600] mb-2">
                        <span class="w-8 h-[2px] bg-[#FF6600]"></span>
                        <span>{{ $page?->section_2_subtitle ?: 'QUALITY POLICY' }}</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-[#1C1C1C] tracking-tight">{{ $page?->section_2_title }}</h2>
                    <p class="mt-2.5 text-[15px] text-[#555555]">{{ $page?->section_2_content }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($extra['values'] as $idx => $val)
                        <div class="ep-card ep-card-hover p-6 ep-reveal" style="transition-delay: {{ $idx * 50 }}ms">
                            <div class="w-11 h-11 rounded-lg {{ $idx % 2 === 0 ? 'bg-[#007BFF]' : 'bg-[#FF6600]' }} text-white font-bold text-sm flex items-center justify-center mb-5">0{{ $idx + 1 }}</div>
                            <h3 class="text-[17px] font-bold text-[#1C1C1C]">{{ $val['title'] ?? '' }}</h3>
                            <p class="mt-2 text-[14px] text-[#555555] leading-relaxed">{{ $val['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Divisions / Team -->
    @if($team->isNotEmpty())
        <section class="py-20 bg-white">
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
                <div class="text-center max-w-2xl mx-auto mb-14 ep-reveal">
                    <span class="text-[12px] font-bold uppercase tracking-[0.14em] text-[#007BFF]">OUR DIVISIONS</span>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-bold text-[#1C1C1C] tracking-tight">Meet Our Engineering Teams</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($team as $idx => $member)
                        <div class="ep-card ep-card-hover p-6 text-center group ep-reveal" style="transition-delay: {{ $idx * 50 }}ms">
                            <div class="w-24 h-24 rounded-full overflow-hidden mx-auto mb-5 bg-[#F2F2F2] ring-4 ring-[#007BFF]/15">
                                @if($member->photo_path)
                                    <img src="{{ \App\Models\SiteSetting::mediaUrl($member->photo_path) }}" alt="{{ $member->name }}" class="w-full h-full object-cover ep-img-zoom">
                                @endif
                            </div>
                            <h3 class="text-[16px] font-bold text-[#1C1C1C]">{{ $member->name }}</h3>
                            <p class="text-[12px] font-semibold text-[#FF6600] mt-1 uppercase tracking-wide">{{ $member->role }}</p>
                            <p class="text-[13px] text-[#555555] mt-3 leading-relaxed">{{ $member->bio }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
