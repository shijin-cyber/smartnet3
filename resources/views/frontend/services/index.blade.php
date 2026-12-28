@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: 'Services — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics'))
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

    <!-- Category Filters & Services Grid -->
    <section class="py-20 sm:py-24 bg-[#F4F8FC]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12 pb-6 border-b border-[#0B2545]/12 ep-reveal">
                <div>
                    <div class="inline-flex items-center gap-2.5 font-mono-label text-[11px] font-bold uppercase tracking-[0.16em] text-[#007BFF] mb-2">
                        <span class="w-8 h-[2px] bg-[#007BFF]"></span>
                        <span>{{ $page?->section_1_subtitle ?: 'OUR PORTFOLIO' }}</span>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold uppercase text-[#0B2545] tracking-[-0.025em]">{{ $page?->section_1_title }}</h2>
                </div>

                @if($categories->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                        <a href="{{ route('services') }}" class="py-2 border-b-2 font-display text-[12px] font-bold uppercase tracking-[0.1em] transition {{ !$selectedCategory || $selectedCategory === 'all' ? 'border-[#FF6600] text-[#0B2545]' : 'border-transparent text-[#52647A] hover:text-[#007BFF]' }}">
                            All
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('services', ['category' => $cat]) }}" class="py-2 border-b-2 font-display text-[12px] font-bold uppercase tracking-[0.1em] transition {{ $selectedCategory === $cat ? 'border-[#FF6600] text-[#0B2545]' : 'border-transparent text-[#52647A] hover:text-[#007BFF]' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($services as $index => $service)
                    <div class="group hw-card overflow-hidden flex flex-col ep-reveal" style="transition-delay: {{ ($index % 3) * 55 }}ms">
                        <a href="{{ route('services.show', $service->slug) }}" class="block aspect-[16/10] bg-[#0B3B6B] relative overflow-hidden">
                            @if($service->card_image)
                                <img src="{{ \App\Models\SiteSetting::mediaUrl($service->card_image) }}" alt="{{ $service->title }}" class="w-full h-full object-cover hw-photo">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-[#082C54]/70 via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                                @if($service->category)
                                    <span class="px-3 py-1 bg-white/95 text-[#0B2545] font-mono-label text-[10px] font-semibold uppercase tracking-[0.08em]">{{ $service->category }}</span>
                                @endif
                                @if($service->badge)
                                    <span class="px-3 py-1 bg-[#FF6600] text-white font-mono-label text-[10px] font-semibold uppercase tracking-[0.08em]">{{ $service->badge }}</span>
                                @endif
                            </div>
                            <div class="absolute bottom-4 left-4 w-11 h-11 bg-white text-[#007BFF] shadow flex items-center justify-center group-hover:bg-[#007BFF] group-hover:text-white transition">
                                <x-service-icon :name="$service->icon" class="w-5 h-5" />
                            </div>
                        </a>

                        <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                            <div>
                                <a href="{{ route('services.show', $service->slug) }}" class="font-display text-[20px] font-extrabold uppercase tracking-[-0.015em] text-[#0B2545] group-hover:text-[#007BFF] transition block">
                                    {{ $service->title }}
                                </a>
                                <p class="mt-2 text-[14px] text-[#52647A] leading-relaxed">{{ $service->short_description }}</p>

                                @if(!empty($service->features))
                                    <ul class="mt-4 space-y-2">
                                        @foreach(array_slice($service->features, 0, 3) as $feat)
                                            <li class="flex items-center gap-2.5 text-[12.5px] font-medium text-[#22344B]">
                                                <span class="w-1.5 h-1.5 bg-[#FF6600] shrink-0"></span>
                                                {{ $feat['title'] ?? '' }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div class="pt-4 border-t border-[#0B2545]/10 flex items-center justify-between">
                                <a href="{{ route('services.show', $service->slug) }}" class="font-display text-[12.5px] font-bold uppercase tracking-[0.1em] text-[#0B3B6B] hover:text-[#FF6600] transition">
                                    View Details <span class="ep-btn-arrow">→</span>
                                </a>
                                <a href="{{ route('contact', ['service' => $service->id]) }}" class="font-mono-label text-[11px] font-semibold uppercase tracking-[0.08em] text-[#52647A] hover:text-[#0B2545] transition">
                                    Enquire
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full hw-card p-12 text-center text-sm text-[#52647A]">
                        No active services found in this category.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Engagement Lifecycle -->
    <section class="relative py-20 bg-gradient-to-br from-[#082C54] via-[#0B3B6B] to-[#0E4A85] text-white overflow-hidden">
        <div class="hw-grain absolute inset-0 opacity-50"></div>
        <div class="relative z-10 max-w-[1400px] mx-auto px-5 sm:px-10">
            <div class="text-center max-w-2xl mx-auto mb-12 ep-reveal">
                <span class="font-mono-label text-[11px] font-bold uppercase tracking-[0.16em] text-[#FFB07C]">EXECUTION PROCESS</span>
                <h2 class="mt-2 font-display text-3xl sm:text-4xl font-extrabold uppercase text-white tracking-[-0.02em]">{{ $extra['process_banner_title'] ?? 'How Every Integration Works' }}</h2>
                <p class="mt-2.5 text-[15px] text-white/80">{{ $extra['process_banner_subtitle'] ?? 'Structured delivery from initial consultancy to AMC support.' }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['01', 'Environment Audit', 'Assess existing requirements, infrastructure, and business goals.'],
                    ['02', 'Solution Design', 'Vendor-neutral blueprints, architecture diagrams, and BOM planning.'],
                    ['03', 'Turnkey Deployment', 'Supply, install, configure, and stress-test across every layer.'],
                    ['04', 'Lifecycle & AMC', 'Dedicated support desk, repairs, and preventive maintenance contracts.'],
                ] as [$num, $title, $desc])
                    <div class="ep-spotlight-card p-6 ep-reveal">
                        <span class="inline-block px-3 py-1 bg-[#FF6600] text-white font-mono-label text-[11px] font-bold">{{ $num }}</span>
                        <h3 class="mt-4 font-display text-lg font-bold uppercase text-white">{{ $title }}</h3>
                        <p class="mt-2 text-[13.5px] text-white/75 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
