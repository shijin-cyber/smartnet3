@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: 'Gallery — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics'))
@section('meta_description', $page?->meta_description ?: '')

@section('content')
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

    <!-- Filter & Grid -->
    <section class="py-16 sm:py-24 bg-[#F7F7F7]">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 ep-reveal">
                <div>
                    <div class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.12em] text-[#FF6600] mb-2">
                        <span class="w-8 h-[2px] bg-[#FF6600]"></span>
                        <span>{{ $page?->section_1_subtitle ?: 'PORTFOLIO' }}</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-[#1C1C1C] tracking-tight">{{ $page?->section_1_title }}</h2>
                    <p class="mt-1.5 text-[14.5px] text-[#555555]">{{ $page?->section_1_content }}</p>
                </div>

                @if($categories->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('gallery') }}" class="px-5 py-2 text-[12px] font-semibold uppercase tracking-wide {{ !$selectedCategory || $selectedCategory === 'all' ? 'ep-btn-blue' : 'ep-btn-pill' }}">
                            All
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('gallery', ['category' => $cat]) }}" class="px-5 py-2 text-[12px] font-semibold uppercase tracking-wide {{ $selectedCategory === $cat ? 'ep-btn-blue' : 'ep-btn-pill' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($items as $idx => $item)
                    @php $imgUrl = \App\Models\SiteSetting::mediaUrl($item->image_path); @endphp
                    <button type="button"
                            onclick="openGalleryModal(@js($imgUrl), @js($item->title), @js($item->category), @js($item->caption))"
                            class="group text-left ep-card ep-card-hover overflow-hidden cursor-pointer flex flex-col ep-reveal"
                            style="transition-delay: {{ ($idx % 3) * 50 }}ms">
                        <div class="h-56 w-full bg-[#1C1C1C] relative overflow-hidden">
                            <img src="{{ $imgUrl }}" alt="{{ $item->alt_text ?: $item->title }}" class="w-full h-full object-cover ep-img-zoom">
                            <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#007BFF] text-white text-[10.5px] font-semibold uppercase">{{ $item->category }}</span>
                            <span class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/90 text-[#1C1C1C] flex items-center justify-center font-bold group-hover:bg-[#FF6600] group-hover:text-white transition">↗</span>
                        </div>
                        <div class="p-5 flex-1">
                            <h3 class="text-[16px] font-bold text-[#1C1C1C] group-hover:text-[#007BFF] transition">{{ $item->title }}</h3>
                            @if($item->caption)
                                <p class="mt-1.5 text-[13.5px] text-[#555555] line-clamp-2 leading-relaxed">{{ $item->caption }}</p>
                            @endif
                        </div>
                    </button>
                @empty
                    <div class="col-span-full ep-card p-12 text-center text-sm text-[#666666]">
                        No gallery items found in this category.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="galleryModal" class="hidden fixed inset-0 z-50 bg-black/85 backdrop-blur-sm p-4 flex items-center justify-center" onclick="if(event.target === this) closeGalleryModal()">
        <div class="max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl">
            <div class="relative bg-[#1C1C1C]">
                <img id="modalImage" src="" alt="" class="w-full max-h-[68vh] object-contain mx-auto">
                <button type="button" onclick="closeGalleryModal()" class="absolute top-4 right-4 px-4 py-2 ep-btn-orange text-xs font-bold uppercase cursor-pointer">Close ×</button>
            </div>
            <div class="p-6">
                <span id="modalCategory" class="px-3 py-1 rounded-full bg-[#007BFF] text-white text-[10.5px] font-semibold uppercase"></span>
                <h3 id="modalTitle" class="mt-3 text-xl font-bold text-[#1C1C1C]"></h3>
                <p id="modalCaption" class="mt-1.5 text-[14px] text-[#555555]"></p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openGalleryModal(src, title, category, caption) {
        document.getElementById('modalImage').src = src;
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalCategory').textContent = category || '';
        document.getElementById('modalCaption').textContent = caption || '';
        document.getElementById('galleryModal').classList.remove('hidden');
    }
    function closeGalleryModal() {
        document.getElementById('galleryModal').classList.add('hidden');
    }
</script>
@endpush
