@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: 'Contact Us — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics'))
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
                @if(!empty($extra['response_sla']))
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 bg-white/10 border border-white/20 font-mono-label text-[11.5px] font-medium text-white">
                        <span class="w-2 h-2 bg-[#FF6600]"></span>
                        {{ $extra['response_sla'] }}
                    </div>
                @endif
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

    <!-- Form + Contact Details -->
    <section class="py-16 sm:py-24 bg-[#F4F8FC]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Form Card -->
            <div class="lg:col-span-7 ep-reveal">
                <div class="hw-card p-7 sm:p-10">
                    <div class="font-mono-label text-[11px] font-bold uppercase tracking-[0.14em] text-[#007BFF]">{{ $page?->section_1_subtitle ?: 'GET IN TOUCH' }}</div>
                    <h2 class="mt-2 font-display text-2xl sm:text-3xl font-extrabold uppercase text-[#0B2545] tracking-[-0.02em]">{{ $page?->section_1_title }}</h2>
                    <p class="mt-2 text-[14.5px] text-[#52647A]">{{ $page?->section_1_content }}</p>

                    @if(session('success'))
                        <div class="mt-6 bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-500 p-4 text-sm text-emerald-800 font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mt-6 bg-rose-50 border border-rose-200 border-l-4 border-l-rose-500 p-4 text-sm text-rose-800">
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
                                <label class="block font-mono-label text-[11px] font-semibold uppercase tracking-[0.08em] text-[#0B2545] mb-2">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Your name" class="w-full bg-[#F8FAFD] border border-[#0B2545]/18 px-4 py-3 text-[14px] text-[#0B2545] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                            <div>
                                <label class="block font-mono-label text-[11px] font-semibold uppercase tracking-[0.08em] text-[#0B2545] mb-2">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email', request('email')) }}" required placeholder="you@company.com" class="w-full bg-[#F8FAFD] border border-[#0B2545]/18 px-4 py-3 text-[14px] text-[#0B2545] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                            <div>
                                <label class="block font-mono-label text-[11px] font-semibold uppercase tracking-[0.08em] text-[#0B2545] mb-2">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+91 98461 36665" class="w-full bg-[#F8FAFD] border border-[#0B2545]/18 px-4 py-3 text-[14px] text-[#0B2545] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                            <div>
                                <label class="block font-mono-label text-[11px] font-semibold uppercase tracking-[0.08em] text-[#0B2545] mb-2">Company / Organization</label>
                                <input type="text" name="company" value="{{ old('company') }}" placeholder="Company name" class="w-full bg-[#F8FAFD] border border-[#0B2545]/18 px-4 py-3 text-[14px] text-[#0B2545] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block font-mono-label text-[11px] font-semibold uppercase tracking-[0.08em] text-[#0B2545] mb-2">Service Interested In</label>
                                <select name="service_id" class="w-full bg-[#F8FAFD] border border-[#0B2545]/18 px-4 py-3 text-[14px] text-[#0B2545] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                                    <option value="">General Inquiry</option>
                                    @foreach($services as $svc)
                                        <option value="{{ $svc->id }}" {{ (string) old('service_id', $preselectedServiceId) === (string) $svc->id ? 'selected' : '' }}>
                                            {{ $svc->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-mono-label text-[11px] font-semibold uppercase tracking-[0.08em] text-[#0B2545] mb-2">Subject</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Project quotation / consultation" class="w-full bg-[#F8FAFD] border border-[#0B2545]/18 px-4 py-3 text-[14px] text-[#0B2545] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block font-mono-label text-[11px] font-semibold uppercase tracking-[0.08em] text-[#0B2545] mb-2">Project Details / Message *</label>
                            <textarea name="message" rows="5" required placeholder="Tell us about your requirements, timeline, or questions..." class="w-full bg-[#F8FAFD] border border-[#0B2545]/18 px-4 py-3 text-[14px] text-[#0B2545] focus:bg-white focus:border-[#007BFF] focus:outline-none focus:ring-2 focus:ring-[#007BFF]/20 transition">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-9 py-3.5 ep-btn-orange font-display text-[13.5px] font-bold uppercase tracking-[0.06em] cursor-pointer">
                            <span>Send Inquiry</span>
                            <span class="ep-btn-arrow">→</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Info + Map -->
            <div class="lg:col-span-5 space-y-6 ep-reveal">
                <div class="bg-gradient-to-br from-[#0B3B6B] to-[#082C54] text-white p-7 sm:p-8 space-y-5 shadow-xl border-t-4 border-t-[#FF6600]">
                    <div class="font-mono-label text-[11px] font-bold uppercase tracking-[0.14em] text-[#FFB07C]">DIRECT CONTACT</div>
                    <h3 class="font-display text-xl font-bold uppercase text-white">Kochi Headquarters</h3>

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
                    <div class="hw-card p-2.5 h-72">
                        <iframe src="{{ $siteSettings['contact_map_embed'] }}" class="w-full h-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Office Location Map"></iframe>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
