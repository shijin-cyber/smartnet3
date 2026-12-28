@extends('frontend.layouts.app')

@section('meta_title', $service->meta_title ?: ($service->title . ' — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics')))
@section('meta_description', $service->meta_description ?: $service->short_description)

@section('content')
    <!-- Service Hero -->
    <section class="relative bg-[#1C1C1C] text-white py-16 sm:py-24 overflow-hidden">
        @if($service->hero_image ?: $service->card_image)
            <img src="{{ \App\Models\SiteSetting::mediaUrl($service->hero_image ?: $service->card_image) }}" alt="{{ $service->title }}" class="absolute inset-0 w-full h-full object-cover opacity-20">
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-[#141414] via-[#1C1C1C]/90 to-[#034470]/55 pointer-events-none"></div>
        <div class="relative max-w-[1360px] mx-auto px-4 sm:px-8">
            <nav class="flex flex-wrap items-center gap-2 text-[12px] font-medium uppercase tracking-wider text-white/65 mb-7">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <span>/</span>
                <a href="{{ route('services') }}" class="hover:text-white">Services</a>
                <span>/</span>
                <span class="text-[#FF7F45]">{{ $service->title }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="w-11 h-11 rounded-lg bg-[#007BFF] text-white flex items-center justify-center shadow">
                            <x-service-icon :name="$service->icon" class="w-5 h-5" />
                        </span>
                        @if($service->category)
                            <span class="px-3.5 py-1 rounded-full bg-white/10 border border-white/20 text-[11px] font-semibold uppercase">{{ $service->category }}</span>
                        @endif
                        @if($service->badge)
                            <span class="px-3.5 py-1 rounded-full bg-[#FF6600] text-white text-[11px] font-semibold uppercase">{{ $service->badge }}</span>
                        @endif
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-bold tracking-tight leading-[1.1] text-white">{{ $service->title }}</h1>
                    <p class="text-[16px] text-[#D4D4D4] leading-relaxed max-w-2xl">{{ $service->short_description }}</p>

                    <div class="pt-3 flex flex-wrap gap-3.5">
                        <a href="{{ route('contact', ['service' => $service->id]) }}" class="px-7 py-3.5 ep-btn-orange text-[13.5px] font-semibold uppercase tracking-[0.04em]">
                            {{ $service->cta_button_text ?: 'Request Quote' }} →
                        </a>
                        <a href="#overview" class="px-7 py-3.5 ep-btn-pill text-[13.5px] font-semibold uppercase tracking-[0.04em]">
                            View Details ↓
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    @if($service->hero_image ?: $service->card_image)
                        <div class="rounded-2xl overflow-hidden shadow-2xl border border-white/15">
                            <img src="{{ \App\Models\SiteSetting::mediaUrl($service->hero_image ?: $service->card_image) }}" alt="{{ $service->title }}" class="w-full h-auto">
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Highlights Strip -->
    @if(!empty($service->highlights))
        <section class="bg-white border-b border-[#EAEAEA] py-8">
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8 grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($service->highlights as $idx => $hl)
                    <div class="rounded-xl bg-[#F7F7F7] border border-[#E6E6E6] px-5 py-4 border-l-4 {{ $idx % 2 === 0 ? 'border-l-[#007BFF]' : 'border-l-[#FF6600]' }}">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#777777]">{{ $hl['label'] ?? '' }}</div>
                        <div class="mt-1 text-lg font-bold text-[#1C1C1C]">{{ $hl['value'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Main Overview + Sidebar -->
    <section id="overview" class="py-16 sm:py-24 bg-[#F7F7F7]">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-8 space-y-14">
                <div class="ep-card p-8 ep-reveal">
                    <div class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#007BFF] mb-2">OVERVIEW</div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1C1C1C] tracking-tight">{{ $service->overview_title ?: $service->title }}</h2>
                    <div class="mt-4 text-[15px] text-[#4A4A4A] leading-[1.85] whitespace-pre-line">{{ $service->overview_content ?: $service->short_description }}</div>
                </div>

                @if(!empty($service->features))
                    <div class="ep-reveal">
                        <div class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#FF6600] mb-2">CAPABILITIES</div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-[#1C1C1C] tracking-tight">Key Deliverables</h3>
                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                            @foreach($service->features as $idx => $feature)
                                <div class="ep-card ep-card-hover p-6">
                                    <div class="w-9 h-9 rounded-lg {{ $idx % 2 === 0 ? 'bg-[#007BFF]' : 'bg-[#FF6600]' }} text-white flex items-center justify-center font-bold text-sm mb-4">✓</div>
                                    <h4 class="text-[16px] font-bold text-[#1C1C1C]">{{ $feature['title'] ?? '' }}</h4>
                                    <p class="mt-1.5 text-[14px] text-[#555555] leading-relaxed">{{ $feature['description'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($service->process_steps))
                    <div class="ep-reveal">
                        <div class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#007BFF] mb-2">METHODOLOGY</div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-[#1C1C1C] tracking-tight">How We Deliver</h3>
                        <div class="mt-6 space-y-4">
                            @foreach($service->process_steps as $step)
                                <div class="ep-card flex items-start gap-4 p-5">
                                    <div class="w-11 h-11 rounded-lg bg-[#1C1C1C] text-[#FF6600] font-bold text-sm flex items-center justify-center shrink-0">
                                        {{ $step['step'] ?? '01' }}
                                    </div>
                                    <div>
                                        <h4 class="text-[16px] font-bold text-[#1C1C1C]">{{ $step['title'] ?? '' }}</h4>
                                        <p class="mt-1 text-[14px] text-[#555555] leading-relaxed">{{ $step['description'] ?? '' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($service->faqs))
                    <div class="ep-reveal">
                        <div class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#FF6600] mb-2">FAQ</div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-[#1C1C1C] tracking-tight">Frequently Asked Questions</h3>
                        <div class="mt-6 space-y-3">
                            @foreach($service->faqs as $faq)
                                <details class="group ep-card p-5">
                                    <summary class="flex items-center justify-between gap-4 font-bold text-[#1C1C1C] text-[15px] cursor-pointer list-none">
                                        <span>{{ $faq['question'] ?? '' }}</span>
                                        <span class="w-7 h-7 rounded-full bg-[#F2F2F2] text-[#007BFF] flex items-center justify-center font-bold group-open:rotate-45 group-open:bg-[#FF6600] group-open:text-white transition shrink-0">+</span>
                                    </summary>
                                    <p class="mt-3 text-[14px] text-[#555555] leading-relaxed">{{ $faq['answer'] ?? '' }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sticky Sidebar -->
            <aside class="lg:col-span-4 space-y-6">
                <div class="sticky top-28 space-y-6">
                    <div class="rounded-2xl bg-[#1C1C1C] text-white p-7 shadow-xl border-t-4 border-t-[#FF6600]">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#FF7F45] text-[10.5px] font-bold uppercase tracking-wider mb-4">Get Started</span>
                        <h3 class="text-xl font-bold text-white leading-snug">{{ $service->cta_title ?: 'Need ' . $service->title . '?' }}</h3>
                        <p class="mt-2.5 text-[14px] text-[#CCCCCC] leading-relaxed">
                            {{ $service->cta_subtitle ?: 'Share your requirements and our team will prepare a tailored proposal.' }}
                        </p>
                        <a href="{{ route('contact', ['service' => $service->id]) }}" class="mt-6 block text-center w-full py-3.5 px-5 ep-btn-orange text-[13.5px] font-semibold uppercase tracking-wide">
                            {{ $service->cta_button_text ?: 'Request Consultation' }} →
                        </a>
                        @if(!empty($siteSettings['contact_phone']))
                            <div class="mt-5 pt-4 border-t border-white/15 text-[13px] text-[#B8B8B8]">
                                Call: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone']) }}" class="text-white font-semibold hover:text-[#FF6600]">{{ $siteSettings['contact_phone'] }}</a>
                            </div>
                        @endif
                    </div>

                    @if($relatedServices->isNotEmpty())
                        <div class="ep-card p-6">
                            <h4 class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#007BFF] mb-4">Related Services</h4>
                            <div class="space-y-2.5">
                                @foreach($relatedServices as $rel)
                                    <a href="{{ route('services.show', $rel->slug) }}" class="flex items-center justify-between gap-3 p-3 rounded-lg bg-[#F7F7F7] hover:bg-[#007BFF] hover:text-white transition group">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="w-8 h-8 rounded-md bg-white text-[#007BFF] flex items-center justify-center shrink-0 shadow-sm">
                                                <x-service-icon :name="$rel->icon" class="w-4 h-4" />
                                            </span>
                                            <span class="text-[13px] font-semibold truncate">{{ $rel->title }}</span>
                                        </div>
                                        <span>→</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </section>
@endsection
