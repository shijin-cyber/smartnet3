@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: 'Contact Us — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics'))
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
                @if(!empty($extra['response_sla']))
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/10 border border-white/15 text-[12px] font-medium text-white">
                        <span class="w-2 h-2 rounded-full bg-[#FF6600]"></span>
                        {{ $extra['response_sla'] }}
                    </div>
                @endif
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

    <!-- Form + Contact Details -->
    <section class="py-16 sm:py-24 bg-[#F7F7F7]">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Form Card -->
            <div class="lg:col-span-7 ep-reveal">
                <div class="ep-card p-7 sm:p-10">
                    <div class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#007BFF]">{{ $page?->section_1_subtitle ?: 'GET IN TOUCH' }}</div>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-[#1C1C1C] tracking-tight">{{ $page?->section_1_title }}</h2>
                    <p class="mt-2 text-[14.5px] text-[#555555]">{{ $page?->section_1_content }}</p>

                    @if(session('success'))
                        <div class="mt-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mt-6 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="mt-8 space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-[12px] font-semibold uppercase tracking-wide text-[#333333] mb-2">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Your name" class="w-full rounded-lg bg-[#F9F9F9] border border-[#DCDCDC] px-4 py-3 text-[14px] text-[#1C1C1C] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                            <div>
                                <label class="block text-[12px] font-semibold uppercase tracking-wide text-[#333333] mb-2">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email', request('email')) }}" required placeholder="you@company.com" class="w-full rounded-lg bg-[#F9F9F9] border border-[#DCDCDC] px-4 py-3 text-[14px] text-[#1C1C1C] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                            <div>
                                <label class="block text-[12px] font-semibold uppercase tracking-wide text-[#333333] mb-2">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+91 98461 36665" class="w-full rounded-lg bg-[#F9F9F9] border border-[#DCDCDC] px-4 py-3 text-[14px] text-[#1C1C1C] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                            <div>
                                <label class="block text-[12px] font-semibold uppercase tracking-wide text-[#333333] mb-2">Company / Organization</label>
                                <input type="text" name="company" value="{{ old('company') }}" placeholder="Company name" class="w-full rounded-lg bg-[#F9F9F9] border border-[#DCDCDC] px-4 py-3 text-[14px] text-[#1C1C1C] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-[12px] font-semibold uppercase tracking-wide text-[#333333] mb-2">Service Interested In</label>
                                <select name="service_id" class="w-full rounded-lg bg-[#F9F9F9] border border-[#DCDCDC] px-4 py-3 text-[14px] text-[#1C1C1C] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                                    <option value="">General Inquiry</option>
                                    @foreach($services as $svc)
                                        <option value="{{ $svc->id }}" {{ (string) old('service_id', $preselectedServiceId) === (string) $svc->id ? 'selected' : '' }}>
                                            {{ $svc->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[12px] font-semibold uppercase tracking-wide text-[#333333] mb-2">Subject</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Project quotation / consultation" class="w-full rounded-lg bg-[#F9F9F9] border border-[#DCDCDC] px-4 py-3 text-[14px] text-[#1C1C1C] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[12px] font-semibold uppercase tracking-wide text-[#333333] mb-2">Project Details / Message *</label>
                            <textarea name="message" rows="5" required placeholder="Tell us about your requirements, timeline, or questions..." class="w-full rounded-lg bg-[#F9F9F9] border border-[#DCDCDC] px-4 py-3 text-[14px] text-[#1C1C1C] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-9 py-3.5 ep-btn-orange text-[14px] font-semibold uppercase tracking-[0.04em] cursor-pointer">
                            <span>Send Inquiry</span>
                            <span>→</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Info + Map -->
            <div class="lg:col-span-5 space-y-6 ep-reveal">
                <div class="rounded-2xl bg-[#1C1C1C] text-white p-7 sm:p-8 space-y-5 shadow-xl border-t-4 border-t-[#007BFF]">
                    <div class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#FF7F45]">DIRECT CONTACT</div>
                    <h3 class="text-xl font-bold text-white">Kochi Headquarters</h3>

                    @if(!empty($siteSettings['contact_address']))
                        <div>
                            <div class="text-[11px] uppercase tracking-wider text-[#9A9A9A]">Office Address</div>
                            <p class="mt-1.5 text-[14px] text-[#E5E5E5] whitespace-pre-line leading-relaxed">{{ $siteSettings['contact_address'] }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-white/15">
                        @if(!empty($siteSettings['contact_phone']))
                            <div>
                                <div class="text-[11px] uppercase tracking-wider text-[#9A9A9A]">Mobile / WhatsApp</div>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone']) }}" class="mt-1 block text-[14px] font-semibold text-[#FF7F45] hover:underline">{{ $siteSettings['contact_phone'] }}</a>
                            </div>
                        @endif
                        @if(!empty($siteSettings['contact_phone_secondary']))
                            <div>
                                <div class="text-[11px] uppercase tracking-wider text-[#9A9A9A]">Office Line</div>
                                <div class="mt-1 text-[14px] text-white">{{ $siteSettings['contact_phone_secondary'] }}</div>
                            </div>
                        @endif
                        @if(!empty($siteSettings['contact_email']))
                            <div>
                                <div class="text-[11px] uppercase tracking-wider text-[#9A9A9A]">Email</div>
                                <a href="mailto:{{ $siteSettings['contact_email'] }}" class="mt-1 block text-[13.5px] font-medium text-[#5793ED] hover:underline break-all">{{ $siteSettings['contact_email'] }}</a>
                            </div>
                        @endif
                        @if(!empty($siteSettings['contact_support_email']))
                            <div>
                                <div class="text-[11px] uppercase tracking-wider text-[#9A9A9A]">Support Desk</div>
                                <a href="mailto:{{ $siteSettings['contact_support_email'] }}" class="mt-1 block text-[13.5px] text-[#E0E0E0] hover:text-[#FF7F45] break-all">{{ $siteSettings['contact_support_email'] }}</a>
                            </div>
                        @endif
                    </div>

                    @if(!empty($siteSettings['contact_hours']))
                        <div class="pt-4 border-t border-white/15">
                            <div class="text-[11px] uppercase tracking-wider text-[#9A9A9A]">Business Hours</div>
                            <p class="mt-1.5 text-[14px] text-[#E5E5E5]">{{ $siteSettings['contact_hours'] }}</p>
                        </div>
                    @endif
                </div>

                @if(!empty($siteSettings['contact_map_embed']))
                    <div class="ep-card p-2.5 h-72">
                        <iframe src="{{ $siteSettings['contact_map_embed'] }}" class="w-full h-full rounded-lg" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Office Location Map"></iframe>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
