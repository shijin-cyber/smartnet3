@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: 'About Us — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics'))
@section('meta_description', $page?->meta_description ?: '')

@section('content')
    @php $extra = $page?->extra_data ?? []; @endphp

    <!-- Hero -->
    <section class="relative bg-gradient-to-br from-[#082C54] via-[#0B3B6B] to-[#0F5298] text-white py-20 sm:py-28 overflow-hidden">
        <div class="absolute -top-24 right-[8%] w-[420px] h-[420px] rounded-full bg-[#3B9BFF]/22 blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-24 left-[5%] w-[320px] h-[320px] rounded-full bg-[#FF6600]/16 blur-[110px] pointer-events-none"></div>
        <div class="hw-grain absolute inset-0 opacity-60"></div>
        <div class="relative z-10 max-w-[1400px] mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                @if($page?->hero_badge)
                    <span class="inline-flex items-center gap-2.5 font-mono-label text-[11px] font-semibold uppercase tracking-[0.18em] text-[#FFB07C]">
                        <span class="w-2 h-2 bg-[#FF6600]"></span>
                        {{ $page->hero_badge }}
                    </span>
                @endif
                <h1 class="font-display text-4xl sm:text-5xl lg:text-[58px] font-extrabold uppercase tracking-[-0.03em] leading-[0.98] text-white">
                    {{ $page?->hero_title }}
                </h1>
                <div class="h-[3px] w-24 bg-gradient-to-r from-[#FF6600] to-[#3B9BFF]"></div>
                <p class="text-[16px] text-white/85 leading-relaxed max-w-2xl">{{ $page?->hero_subtitle }}</p>
            </div>
            <div class="lg:col-span-5">
                @if($page?->hero_image)
                    <div class="overflow-hidden shadow-[0_24px_60px_-20px_rgba(4,20,40,0.55)] border border-white/20 group bg-[#082C54]">
                        <img src="{{ \App\Models\SiteSetting::mediaUrl($page->hero_image) }}" alt="{{ $page->title }}" class="w-full h-auto hw-photo">
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Story & Mission/Vision -->
    <section class="py-20 sm:py-24 bg-white">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-6 space-y-6 ep-reveal">
                <div class="inline-flex items-center gap-2.5 font-mono-label text-[11px] font-bold uppercase tracking-[0.16em] text-[#007BFF]">
                    <span class="w-8 h-[2px] bg-[#007BFF]"></span>
                    <span>{{ $page?->section_1_subtitle ?: 'OUR STORY' }}</span>
                </div>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold uppercase text-[#0B2545] tracking-[-0.025em] leading-[1.02]">{{ $page?->section_1_title }}</h2>
                <div class="h-[3px] w-20 bg-gradient-to-r from-[#007BFF] to-[#FF6600]"></div>
                <div class="text-[15.5px] text-[#3E5066] leading-[1.85] whitespace-pre-line">{{ $page?->section_1_content }}</div>
            </div>
            <div class="lg:col-span-6 space-y-6 ep-reveal">
                @if(!empty($extra['mission']))
                    <div class="hw-card p-8 border-l-4 border-l-[#007BFF]">
                        <span class="font-mono-label text-[11px] font-bold uppercase tracking-[0.14em] text-[#007BFF]">Our Mission</span>
                        <p class="mt-3 text-[16px] text-[#1F344E] leading-relaxed">{{ $extra['mission'] }}</p>
                    </div>
                @endif
                @if(!empty($extra['vision']))
                    <div class="bg-gradient-to-br from-[#0B3B6B] to-[#082C54] text-white p-8 border-l-4 border-l-[#FF6600] shadow-lg">
                        <span class="font-mono-label text-[11px] font-bold uppercase tracking-[0.14em] text-[#FFB07C]">Our Vision</span>
                        <p class="mt-3 text-[16px] text-white/90 leading-relaxed">{{ $extra['vision'] }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Core Values -->
    @if(!empty($extra['values']))
        <section class="py-20 sm:py-24 bg-[#F4F8FC] border-y border-[#0B2545]/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-10">
                <div class="max-w-2xl mb-12 ep-reveal">
                    <div class="inline-flex items-center gap-2.5 font-mono-label text-[11px] font-bold uppercase tracking-[0.16em] text-[#FF6600] mb-3">
                        <span class="w-8 h-[2px] bg-[#FF6600]"></span>
                        <span>{{ $page?->section_2_subtitle ?: 'QUALITY POLICY' }}</span>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold uppercase text-[#0B2545] tracking-[-0.025em]">{{ $page?->section_2_title }}</h2>
                    <p class="mt-2.5 text-[15px] text-[#52647A]">{{ $page?->section_2_content }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($extra['values'] as $idx => $val)
                        <div class="hw-card p-6 ep-reveal" style="transition-delay: {{ $idx * 50 }}ms">
                            <div class="w-11 h-11 {{ $idx % 2 === 0 ? 'bg-[#007BFF]' : 'bg-[#FF6600]' }} text-white font-mono-label font-bold text-sm flex items-center justify-center mb-5">0{{ $idx + 1 }}</div>
                            <h3 class="font-display text-[18px] font-extrabold uppercase text-[#0B2545]">{{ $val['title'] ?? '' }}</h3>
                            <p class="mt-2 text-[14px] text-[#52647A] leading-relaxed">{{ $val['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Divisions / Team -->
    @if($team->isNotEmpty())
        <section class="py-20 sm:py-24 bg-white">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-10">
                <div class="text-center max-w-2xl mx-auto mb-14 ep-reveal">
                    <span class="font-mono-label text-[11px] font-bold uppercase tracking-[0.16em] text-[#007BFF]">OUR DIVISIONS</span>
                    <h2 class="mt-2 font-display text-3xl sm:text-4xl font-extrabold uppercase text-[#0B2545] tracking-[-0.025em]">Meet Our Engineering Teams</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($team as $idx => $member)
                        <div class="hw-card p-6 text-center group ep-reveal" style="transition-delay: {{ $idx * 50 }}ms">
                            <div class="w-24 h-24 overflow-hidden mx-auto mb-5 bg-[#F4F8FC] border-2 border-[#0B3B6B]/15">
                                @if($member->photo_path)
                                    <img src="{{ \App\Models\SiteSetting::mediaUrl($member->photo_path) }}" alt="{{ $member->name }}" class="w-full h-full object-cover hw-photo">
                                @endif
                            </div>
                            <h3 class="font-display text-[17px] font-extrabold uppercase text-[#0B2545]">{{ $member->name }}</h3>
                            <p class="font-mono-label text-[11px] font-semibold text-[#FF6600] mt-1 uppercase tracking-[0.08em]">{{ $member->role }}</p>
                            <p class="text-[13.5px] text-[#52647A] mt-3 leading-relaxed">{{ $member->bio }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
