@extends('frontend.layouts.app')

@section('meta_title', $page?->meta_title ?: 'Gallery — ' . ($siteSettings['site_name'] ?? 'Smartnet Informatics'))
@section('meta_description', $page?->meta_description ?: '')

@section('content')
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

    <!-- Filter & Grid -->
    <section class="py-16 sm:py-24 bg-[#F4F8FC]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12 pb-6 border-b border-[#0B2545]/12 ep-reveal">
                <div>
                    <div class="inline-flex items-center gap-2.5 font-mono-label text-[11px] font-bold uppercase tracking-[0.16em] text-[#FF6600] mb-2">
                        <span class="w-8 h-[2px] bg-[#FF6600]"></span>
                        <span>{{ $page?->section_1_subtitle ?: 'PORTFOLIO' }}</span>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold uppercase text-[#0B2545] tracking-[-0.025em]">{{ $page?->section_1_title }}</h2>
                    <p class="mt-1.5 text-[14.5px] text-[#52647A]">{{ $page?->section_1_content }}</p>
                </div>

                @if($categories->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                        <a href="{{ route('gallery') }}" class="py-2 border-b-2 font-display text-[12px] font-bold uppercase tracking-[0.1em] transition {{ !$selectedCategory || $selectedCategory === 'all' ? 'border-[#FF6600] text-[#0B2545]' : 'border-transparent text-[#52647A] hover:text-[#007BFF]' }}">
                            All
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('gallery', ['category' => $cat]) }}" class="py-2 border-b-2 font-display text-[12px] font-bold uppercase tracking-[0.1em] transition {{ $selectedCategory === $cat ? 'border-[#FF6600] text-[#0B2545]' : 'border-transparent text-[#52647A] hover:text-[#007BFF]' }}">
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
                            data-gallery-idx="{{ $idx }}"
                            data-gallery-src="{{ $imgUrl }}"
                            data-gallery-title="{{ $item->title }}"
                            data-gallery-category="{{ $item->category }}"
                            data-gallery-caption="{{ $item->caption }}"
                            onclick="openGalleryByIndex({{ $idx }})"
                            class="group text-left hw-card overflow-hidden cursor-pointer flex flex-col ep-reveal"
                            style="transition-delay: {{ ($idx % 3) * 50 }}ms">
                        <div class="aspect-[16/10] w-full bg-[#0B3B6B] relative overflow-hidden">
                            <img src="{{ $imgUrl }}" alt="{{ $item->alt_text ?: $item->title }}" class="w-full h-full object-cover hw-photo">
                            <span class="absolute top-4 left-4 px-3 py-1 bg-[#007BFF] text-white font-mono-label text-[10px] font-semibold uppercase tracking-[0.1em]">{{ $item->category }}</span>
                            <span class="absolute top-4 right-4 w-9 h-9 bg-white/95 text-[#0B2545] flex items-center justify-center font-bold group-hover:bg-[#FF6600] group-hover:text-white transition">↗</span>
                        </div>
                        <div class="p-6 flex-1">
                            <h3 class="font-display text-[17px] font-extrabold uppercase tracking-[-0.01em] text-[#0B2545] group-hover:text-[#007BFF] transition">{{ $item->title }}</h3>
                            @if($item->caption)
                                <p class="mt-2 text-[13.5px] text-[#52647A] line-clamp-2 leading-relaxed">{{ $item->caption }}</p>
                            @endif
                        </div>
                    </button>
                @empty
                    <div class="col-span-full hw-card p-12 text-center text-sm text-[#52647A]">
                        No gallery items found in this category.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Upgraded Lightbox Modal (Keyboard Esc / Prev / Next) -->
    <div id="galleryModal" class="hidden fixed inset-0 z-50 bg-[#061B33]/92 backdrop-blur-md p-4 flex items-center justify-center" onclick="if(event.target === this) closeGalleryModal()">
        <div class="max-w-5xl w-full bg-white overflow-hidden shadow-2xl border border-white/15">
            <div class="relative bg-[#082C54] flex items-center justify-center">
                <img id="modalImage" src="" alt="" class="w-full max-h-[68vh] object-contain mx-auto">

                <button type="button" onclick="stepGallery(-1)" aria-label="Previous image" class="absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-[#082C54]/80 hover:bg-[#FF6600] border border-white/25 text-white flex items-center justify-center transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" onclick="stepGallery(1)" aria-label="Next image" class="absolute right-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-[#082C54]/80 hover:bg-[#FF6600] border border-white/25 text-white flex items-center justify-center transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" onclick="closeGalleryModal()" class="absolute top-4 right-4 px-4 py-2 bg-[#FF6600] hover:bg-white hover:text-[#0B2545] text-white font-display text-xs font-bold uppercase tracking-[0.08em] transition cursor-pointer">
                    Close ×
                </button>
                <span id="modalCounter" class="absolute bottom-4 left-4 px-3 py-1 bg-[#082C54]/85 border border-white/20 text-white font-mono-label text-[11px] font-semibold"></span>
            </div>
            <div class="p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span id="modalCategory" class="inline-block px-3 py-1 bg-[#007BFF] text-white font-mono-label text-[10px] font-semibold uppercase tracking-[0.1em]"></span>
                    <h3 id="modalTitle" class="mt-2.5 font-display text-xl font-extrabold uppercase text-[#0B2545]"></h3>
                    <p id="modalCaption" class="mt-1 text-[14px] text-[#52647A]"></p>
                </div>
                <span class="hidden sm:inline font-mono-label text-[10.5px] uppercase tracking-[0.1em] text-[#7A8BA0] shrink-0">Use ← → or Esc</span>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let galleryIdx = 0;
    const getGalleryCards = () => Array.from(document.querySelectorAll('[data-gallery-idx]'));

    function renderGalleryModal(index) {
        const cards = getGalleryCards();
        if (!cards.length) return;
        galleryIdx = (index + cards.length) % cards.length;
        const card = cards[galleryIdx];
        document.getElementById('modalImage').src = card.dataset.gallerySrc || '';
        document.getElementById('modalTitle').textContent = card.dataset.galleryTitle || '';
        document.getElementById('modalCategory').textContent = card.dataset.galleryCategory || '';
        document.getElementById('modalCaption').textContent = card.dataset.galleryCaption || '';
        document.getElementById('modalCounter').textContent = `${String(galleryIdx + 1).padStart(2, '0')} / ${String(cards.length).padStart(2, '0')}`;
    }

    function openGalleryByIndex(index) {
        renderGalleryModal(index);
        document.getElementById('galleryModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function stepGallery(delta) {
        renderGalleryModal(galleryIdx + delta);
    }

    function closeGalleryModal() {
        document.getElementById('galleryModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', (e) => {
        const modal = document.getElementById('galleryModal');
        if (!modal || modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeGalleryModal();
        if (e.key === 'ArrowLeft') stepGallery(-1);
        if (e.key === 'ArrowRight') stepGallery(1);
    });
</script>
@endpush
