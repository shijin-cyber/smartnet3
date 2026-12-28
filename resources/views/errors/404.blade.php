@extends('frontend.layouts.app')

@section('meta_title', 'Page Not Found — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics'))

@section('content')
    <section class="relative bg-gradient-to-br from-[#082C54] via-[#0B3B6B] to-[#0F5298] text-white min-h-[68vh] flex items-center overflow-hidden">
        <div class="absolute -top-24 right-[10%] w-[440px] h-[440px] rounded-full bg-[#3B9BFF]/22 blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-24 left-[8%] w-[340px] h-[340px] rounded-full bg-[#FF6600]/18 blur-[110px] pointer-events-none"></div>
        <div class="hw-grain absolute inset-0 opacity-60"></div>

        <div class="relative z-10 max-w-[1400px] mx-auto w-full px-5 sm:px-10 py-24">
            <div class="max-w-3xl space-y-7">
                <p class="font-mono-label text-[11px] font-semibold uppercase tracking-[0.2em] text-[#FFB07C] flex items-center gap-2.5">
                    <span class="w-2 h-2 bg-[#FF6600]"></span>
                    <span>ERROR 404 // ROUTE NOT FOUND</span>
                </p>

                <h1 class="font-display font-extrabold uppercase tracking-[-0.04em] leading-[0.88] text-[96px] sm:text-[148px] text-white">
                    4<span class="text-[#FFE0CC]">0</span>4
                </h1>

                <div class="h-[3px] w-28 bg-gradient-to-r from-[#FF6600] to-[#3B9BFF]"></div>

                <p class="text-[16px] sm:text-[18px] text-white/82 leading-relaxed max-w-xl">
                    The page you are looking for may have moved, been renamed, or is temporarily unavailable. Let's get you back to Smartnet Informatics.
                </p>

                <div class="pt-3 flex flex-wrap items-center gap-4">
                    <a href="{{ route('home') }}" class="hw-btn-light px-8 py-3.5 text-[13px]">
                        <span>Back to Home</span>
                        <span class="ep-btn-arrow">→</span>
                    </a>
                    <a href="{{ route('services') }}" class="hw-btn-outline-light px-8 py-3.5 text-[13px]">
                        <span>Explore Services</span>
                        <span class="ep-btn-arrow">→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
