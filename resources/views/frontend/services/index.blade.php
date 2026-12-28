@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: 'Services — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics'))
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

    <!-- Category Filters & Services Grid -->
    <section class="py-20 bg-[#F7F7F7]">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 ep-reveal">
                <div>
                    <div class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.12em] text-[#007BFF] mb-2">
                        <span class="w-8 h-[2px] bg-[#007BFF]"></span>
                        <span>{{ $page?->section_1_subtitle ?: 'OUR PORTFOLIO' }}</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-[#1C1C1C] tracking-tight">{{ $page?->section_1_title }}</h2>
                </div>

                @if($categories->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('services') }}" class="px-5 py-2 text-[12px] font-semibold uppercase tracking-wide {{ !$selectedCategory || $selectedCategory === 'all' ? 'ep-btn-blue' : 'ep-btn-pill' }}">
                            All
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('services', ['category' => $cat]) }}" class="px-5 py-2 text-[12px] font-semibold uppercase tracking-wide {{ $selectedCategory === $cat ? 'ep-btn-blue' : 'ep-btn-pill' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($services as $index => $service)
                    <div class="group ep-card ep-card-hover overflow-hidden flex flex-col ep-reveal" style="transition-delay: {{ ($index % 3) * 55 }}ms">
                        <a href="{{ route('services.show', $service->slug) }}" class="block h-52 bg-[#1C1C1C] relative overflow-hidden">
                            @if($service->card_image)
                                <img src="{{ \App\Models\SiteSetting::mediaUrl($service->card_image) }}" alt="{{ $service->title }}" class="w-full h-full object-cover ep-img-zoom">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                                @if($service->category)
                                    <span class="px-3 py-1 rounded-full bg-white/92 text-[#1C1C1C] text-[10.5px] font-semibold uppercase">{{ $service->category }}</span>
                                @endif
                                @if($service->badge)
                                    <span class="px-3 py-1 rounded-full bg-[#FF6600] text-white text-[10.5px] font-semibold uppercase">{{ $service->badge }}</span>
                                @endif
                            </div>
                            <div class="absolute bottom-4 left-4 w-11 h-11 rounded-lg bg-white text-[#007BFF] shadow flex items-center justify-center group-hover:bg-[#007BFF] group-hover:text-white transition">
                                <x-service-icon :name="$service->icon" class="w-5 h-5" />
                            </div>
                        </a>

                        <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                            <div>
                                <a href="{{ route('services.show', $service->slug) }}" class="text-[19px] font-bold text-[#1C1C1C] group-hover:text-[#007BFF] transition block">
                                    {{ $service->title }}
                                </a>
                                <p class="mt-2 text-[14px] text-[#555555] leading-relaxed">{{ $service->short_description }}</p>

                                @if(!empty($service->features))
                                    <ul class="mt-4 space-y-2">
                                        @foreach(array_slice($service->features, 0, 3) as $feat)
                                            <li class="flex items-center gap-2.5 text-[12.5px] font-medium text-[#333333]">
                                                <span class="w-2 h-2 rounded-full bg-[#FF6600] shrink-0"></span>
                                                {{ $feat['title'] ?? '' }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div class="pt-4 border-t border-[#EFEFEF] flex items-center justify-between">
                                <a href="{{ route('services.show', $service->slug) }}" class="text-[13px] font-semibold text-[#007BFF] hover:text-[#FF6600] transition">
                                    View Details →
                                </a>
                                <a href="{{ route('contact', ['service' => $service->id]) }}" class="text-[12px] font-semibold uppercase text-[#666666] hover:text-[#1C1C1C] transition">
                                    Enquire
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full ep-card p-12 text-center text-sm text-[#666666]">
                        No active services found in this category.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Engagement Lifecycle -->
    <section class="py-20 bg-[#1C1C1C] text-white">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 ep-reveal">
                <span class="text-[12px] font-bold uppercase tracking-[0.14em] text-[#FF7F45]">EXECUTION PROCESS</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-bold text-white tracking-tight">{{ $extra['process_banner_title'] ?? 'How Every Integration Works' }}</h2>
                <p class="mt-2.5 text-[15px] text-[#CCCCCC]">{{ $extra['process_banner_subtitle'] ?? 'Structured delivery from initial consultancy to AMC support.' }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['01', 'Environment Audit', 'Assess existing requirements, infrastructure, and business goals.'],
                    ['02', 'Solution Design', 'Vendor-neutral blueprints, architecture diagrams, and BOM planning.'],
                    ['03', 'Turnkey Deployment', 'Supply, install, configure, and stress-test across every layer.'],
                    ['04', 'Lifecycle & AMC', 'Dedicated support desk, repairs, and preventive maintenance contracts.'],
                ] as [$num, $title, $desc])
                    <div class="rounded-xl bg-[#262626] border border-white/10 p-6 hover:border-[#007BFF]/60 transition ep-reveal">
                        <span class="inline-block px-3 py-1 rounded-full bg-[#007BFF] text-white text-[11px] font-bold">{{ $num }}</span>
                        <h3 class="mt-4 text-lg font-bold text-white">{{ $title }}</h3>
                        <p class="mt-2 text-[13.5px] text-[#C2C2C2] leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
