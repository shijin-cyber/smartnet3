@extends('frontend.layouts.app')

@section('meta_title', $service->meta_title ?: ($service->title . ' — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics')))
@section('meta_description', $service->meta_description ?: $service->short_description)

@section('content')
    <!-- Service Hero -->
    <section class="relative bg-gradient-to-br from-[#082C54] via-[#0B3B6B] to-[#0F5298] text-white py-20 sm:py-28 overflow-hidden">
        @if($service->hero_image ?: $service->card_image)
            <img src="{{ \App\Models\SiteSetting::mediaUrl($service->hero_image ?: $service->card_image) }}" alt="{{ $service->title }}" class="absolute inset-0 w-full h-full object-cover opacity-22">
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-[#062140]/92 via-[#0B3B6B]/78 to-[#0F5298]/58 pointer-events-none"></div>
        <div class="hw-grain absolute inset-0 opacity-60"></div>
        <div class="relative z-10 max-w-[1400px] mx-auto px-5 sm:px-10">
            <nav class="flex flex-wrap items-center gap-2 font-mono-label text-[11px] font-medium uppercase tracking-[0.14em] text-white/70 mb-8">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <span>/</span>
                <a href="{{ route('services') }}" class="hover:text-white">Services</a>
                <span>/</span>
                <span class="text-[#FFB07C]">{{ $service->title }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="w-11 h-11 bg-[#007BFF] text-white flex items-center justify-center shadow">
                            <x-service-icon :name="$service->icon" class="w-5 h-5" />
                        </span>
                        @if($service->category)
                            <span class="px-3.5 py-1 bg-white/10 border border-white/25 font-mono-label text-[11px] font-semibold uppercase tracking-[0.1em]">{{ $service->category }}</span>
                        @endif
                        @if($service->badge)
                            <span class="px-3.5 py-1 bg-[#FF6600] text-white font-mono-label text-[11px] font-semibold uppercase tracking-[0.1em]">{{ $service->badge }}</span>
                        @endif
                    </div>

                    <h1 class="font-display text-4xl sm:text-5xl lg:text-[58px] font-extrabold uppercase tracking-[-0.03em] leading-[0.98] text-white">{{ $service->title }}</h1>
                    <div class="h-[3px] w-24 bg-gradient-to-r from-[#FF6600] to-[#3B9BFF]"></div>
                    <p class="text-[16px] text-white/85 leading-relaxed max-w-2xl">{{ $service->short_description }}</p>

                    <div class="pt-2 flex flex-wrap gap-3.5">
                        <a href="{{ route('contact', ['service' => $service->id]) }}" class="px-7 py-3.5 ep-btn-orange font-display text-[13px] font-bold uppercase tracking-[0.06em]">
                            {{ $service->cta_button_text ?: 'Request Quote' }} →
                        </a>
                        <a href="#overview" class="hw-btn-outline-light px-7 py-3.5 text-[13px]">
                            View Details ↓
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    @if($service->hero_image ?: $service->card_image)
                        <div class="overflow-hidden shadow-[0_24px_60px_-20px_rgba(4,20,40,0.55)] border border-white/20 bg-[#082C54]">
                            <img src="{{ \App\Models\SiteSetting::mediaUrl($service->hero_image ?: $service->card_image) }}" alt="{{ $service->title }}" class="w-full h-auto">
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Highlights Strip -->
    @if(!empty($service->highlights))
        <section class="bg-white border-b border-[#0B2545]/10 py-8">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-10 grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($service->highlights as $idx => $hl)
                    <div class="bg-[#F4F8FC] border border-[#0B2545]/10 px-5 py-4 border-l-4 {{ $idx % 2 === 0 ? 'border-l-[#007BFF]' : 'border-l-[#FF6600]' }}">
                        <div class="font-mono-label text-[10.5px] font-bold uppercase tracking-[0.12em] text-[#52647A]">{{ $hl['label'] ?? '' }}</div>
                        <div class="mt-1 font-display text-lg font-extrabold text-[#0B2545]">{{ $hl['value'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Main Overview + Sidebar -->
    <section id="overview" class="py-16 sm:py-24 bg-[#F4F8FC]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-8 space-y-14">
                <div class="hw-card p-8 ep-reveal">
                    <div class="font-mono-label text-[11px] font-bold uppercase tracking-[0.14em] text-[#007BFF] mb-2">OVERVIEW</div>
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-[#0B2545] tracking-[-0.02em]">{{ $service->overview_title ?: $service->title }}</h2>
                    <div class="mt-4 text-[15.5px] text-[#3E5066] leading-[1.85] whitespace-pre-line">{{ $service->overview_content ?: $service->short_description }}</div>
                </div>

                @if(!empty($service->features))
                    <div class="ep-reveal">
                        <div class="font-mono-label text-[11px] font-bold uppercase tracking-[0.14em] text-[#FF6600] mb-2">CAPABILITIES</div>
                        <h3 class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-[#0B2545] tracking-[-0.02em]">Key Deliverables</h3>
                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                            @foreach($service->features as $idx => $feature)
                                <div class="hw-card p-6">
                                    <div class="w-9 h-9 {{ $idx % 2 === 0 ? 'bg-[#007BFF]' : 'bg-[#FF6600]' }} text-white flex items-center justify-center font-bold text-sm mb-4">✓</div>
                                    <h4 class="font-display text-[17px] font-extrabold uppercase text-[#0B2545]">{{ $feature['title'] ?? '' }}</h4>
                                    <p class="mt-1.5 text-[14px] text-[#52647A] leading-relaxed">{{ $feature['description'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($service->process_steps))
                    <div class="ep-reveal">
                        <div class="font-mono-label text-[11px] font-bold uppercase tracking-[0.14em] text-[#007BFF] mb-2">METHODOLOGY</div>
                        <h3 class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-[#0B2545] tracking-[-0.02em]">How We Deliver</h3>
                        <div class="mt-6 space-y-4">
                            @foreach($service->process_steps as $step)
                                <div class="hw-card flex items-start gap-4 p-5">
                                    <div class="w-11 h-11 bg-[#0B3B6B] text-[#FFB07C] font-mono-label font-bold text-sm flex items-center justify-center shrink-0">
                                        {{ $step['step'] ?? '01' }}
                                    </div>
                                    <div>
                                        <h4 class="font-display text-[17px] font-extrabold uppercase text-[#0B2545]">{{ $step['title'] ?? '' }}</h4>
                                        <p class="mt-1 text-[14px] text-[#52647A] leading-relaxed">{{ $step['description'] ?? '' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($service->faqs))
                    <div class="ep-reveal">
                        <div class="font-mono-label text-[11px] font-bold uppercase tracking-[0.14em] text-[#FF6600] mb-2">FAQ</div>
                        <h3 class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-[#0B2545] tracking-[-0.02em]">Frequently Asked Questions</h3>
                        <div class="mt-6 space-y-3">
                            @foreach($service->faqs as $faq)
                                <details class="group hw-card p-5">
                                    <summary class="flex items-center justify-between gap-4 font-display font-bold text-[#0B2545] text-[15.5px] cursor-pointer list-none">
                                        <span>{{ $faq['question'] ?? '' }}</span>
                                        <span class="w-7 h-7 bg-[#F4F8FC] text-[#007BFF] flex items-center justify-center font-bold group-open:rotate-45 group-open:bg-[#FF6600] group-open:text-white transition shrink-0">+</span>
                                    </summary>
                                    <p class="mt-3 text-[14.5px] text-[#52647A] leading-relaxed">{{ $faq['answer'] ?? '' }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sticky Sidebar -->
            <aside class="lg:col-span-4 space-y-6">
                <div class="sticky top-28 space-y-6">
                    <div class="bg-gradient-to-br from-[#0B3B6B] to-[#082C54] text-white p-7 shadow-xl border-t-4 border-t-[#FF6600]">
                        <span class="inline-block px-3 py-1 bg-white/10 text-[#FFB07C] font-mono-label text-[10.5px] font-bold uppercase tracking-[0.12em] mb-4">Get Started</span>
                        <h3 class="font-display text-xl font-bold uppercase text-white leading-snug">{{ $service->cta_title ?: 'Need ' . $service->title . '?' }}</h3>
                        <p class="mt-2.5 text-[14px] text-white/80 leading-relaxed">
                            {{ $service->cta_subtitle ?: 'Share your requirements and our team will prepare a tailored proposal.' }}
                        </p>
                        <a href="{{ route('contact', ['service' => $service->id]) }}" class="mt-6 block text-center w-full py-3.5 px-5 ep-btn-orange font-display text-[13px] font-bold uppercase tracking-[0.06em]">
                            {{ $service->cta_button_text ?: 'Request Consultation' }} →
                        </a>
                        @if(!empty($siteSettings['contact_phone']))
                            <div class="mt-5 pt-4 border-t border-white/15 text-[13px] text-white/75">
                                Call: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone']) }}" class="text-white font-semibold hover:text-[#FFB07C]">{{ $siteSettings['contact_phone'] }}</a>
                            </div>
                        @endif
                    </div>

                    @if($relatedServices->isNotEmpty())
                        <div class="hw-card p-6">
                            <h4 class="font-mono-label text-[11px] font-bold uppercase tracking-[0.14em] text-[#007BFF] mb-4">Related Services</h4>
                            <div class="space-y-2.5">
                                @foreach($relatedServices as $rel)
                                    <a href="{{ route('services.show', $rel->slug) }}" class="flex items-center justify-between gap-3 p-3 bg-[#F4F8FC] hover:bg-[#0B3B6B] hover:text-white transition group">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="w-8 h-8 bg-white text-[#007BFF] flex items-center justify-center shrink-0 shadow-sm">
                                                <x-service-icon :name="$rel->icon" class="w-4 h-4" />
                                            </span>
                                            <span class="font-display text-[13px] font-bold uppercase truncate">{{ $rel->title }}</span>
                                        </div>
                                        <span class="ep-btn-arrow">→</span>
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
