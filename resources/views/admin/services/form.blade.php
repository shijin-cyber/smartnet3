@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Service: ' . $service->title : 'Create New Service')
@section('page_title', $isEdit ? 'Edit Service & Individual View' : 'Create Dynamic Service & View')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <a href="{{ route('admin.services.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">← Back to Services</a>
        @if($isEdit && $service->is_active)
            <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="px-3.5 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100">
                Preview Individual Service Page ↗
            </a>
        @endif
    </div>

    <form action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- Core Identity & Template -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">1. Service Identity & Individual View Layout</h2>
                    <p class="text-xs text-slate-500">Controls card appearance and the dedicated <code class="bg-slate-100 px-1 rounded">/services/{slug}</code> page.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Service Title *</label>
                    <input type="text" id="serviceTitle" name="title" value="{{ old('title', $service->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">URL Slug (auto-generated if blank)</label>
                    <input type="text" id="serviceSlug" name="slug" value="{{ old('slug', $service->slug) }}" placeholder="custom-web-development" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Category</label>
                    <input type="text" name="category" value="{{ old('category', $service->category) }}" placeholder="Software Engineering / Cloud / Security" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Highlight Badge (Optional)</label>
                    <input type="text" name="badge" value="{{ old('badge', $service->badge) }}" placeholder="Most Popular / Enterprise" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Service Icon</label>
                    <select name="icon" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                        @foreach(['code' => 'Code / Software', 'cloud' => 'Cloud Infrastructure', 'shield' => 'Cybersecurity Shield', 'server' => 'Server / NOC', 'globe' => 'Global Network', 'chart' => 'Analytics / BI', 'cpu' => 'AI / Hardware', 'layers' => 'Layers / Solutions'] as $val => $label)
                            <option value="{{ $val }}" {{ old('icon', $service->icon) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Individual Page Template Style</label>
                    <select name="template_style" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                        <option value="modern" {{ old('template_style', $service->template_style) === 'modern' ? 'selected' : '' }}>Modern Executive (Dark Hero + Metrics Strip + Grid)</option>
                        <option value="split" {{ old('template_style', $service->template_style) === 'split' ? 'selected' : '' }}>Split Showcase (Side-by-Side Hero + Sticky Summary)</option>
                        <option value="immersive" {{ old('template_style', $service->template_style) === 'immersive' ? 'selected' : '' }}>Immersive Banner (Full-Bleed Backdrop + Deep Case Flow)</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Short Card Description *</label>
                    <textarea name="short_description" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('short_description', $service->short_description) }}</textarea>
                </div>

                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                        <div>
                            <div class="text-sm font-bold text-slate-800">Published</div>
                            <div class="text-xs text-slate-500">Visible on frontend</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $service->is_featured ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                        <div>
                            <div class="text-sm font-bold text-slate-800">Featured on Home</div>
                            <div class="text-xs text-slate-500">Show on Home page grid</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Images -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-5">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">2. Service Images (Card & Individual Page Hero)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <x-admin.image-field name="card_image" label="Service Card Thumbnail" :current="$service->card_image" />
                <x-admin.image-field name="hero_image" label="Individual Page Hero Image" :current="$service->hero_image" />
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
                <label class="block text-sm font-semibold text-slate-800">Additional Service Showcase Gallery Images (Optional)</label>
                @if(!empty($service->gallery_images))
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($service->gallery_images as $img)
                            <div class="relative rounded-lg border border-slate-200 bg-white p-1.5">
                                <img src="{{ \App\Models\SiteSetting::mediaUrl($img) }}" alt="Gallery" class="h-24 w-full object-cover rounded">
                                <label class="mt-1.5 flex items-center gap-1.5 text-[11px] font-medium text-rose-600 cursor-pointer">
                                    <input type="checkbox" name="remove_gallery_images[]" value="{{ $img }}" class="rounded border-slate-300 text-rose-600">
                                    Remove
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="gallery_uploads[]" multiple accept="image/*,.svg" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
            </div>
        </div>

        <!-- Detailed Overview -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">3. Individual Page Overview Content</h2>
            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Overview Heading</label>
                <input type="text" name="overview_title" value="{{ old('overview_title', $service->overview_title) }}" placeholder="e.g. Bespoke Platforms Engineered for Speed" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Detailed Service Narrative (Supports paragraphs)</label>
                <textarea name="overview_content" rows="6" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('overview_content', $service->overview_content) }}</textarea>
            </div>
        </div>

        <!-- Highlights / Specs Repeater -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">4. Key Metrics / Highlights Strip</h2>
                    <p class="text-xs text-slate-500">Quick key-value highlights displayed prominently on the individual service view.</p>
                </div>
                <button type="button" onclick="addRow('highlightsList', 'highlight')" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100 cursor-pointer">+ Add Metric</button>
            </div>
            <div id="highlightsList" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach(old('highlights', $service->highlights ?? []) as $idx => $hl)
                    <div class="repeater-row flex items-center gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <input type="text" name="highlights[{{ $idx }}][label]" value="{{ $hl['label'] ?? '' }}" placeholder="Label (e.g. Uptime SLA)" class="w-1/2 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        <input type="text" name="highlights[{{ $idx }}][value]" value="{{ $hl['value'] ?? '' }}" placeholder="Value (e.g. 99.99%)" class="w-1/2 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-bold">
                        <button type="button" onclick="this.closest('.repeater-row').remove()" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-1.5 cursor-pointer">✕</button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Features / Deliverables Repeater -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">5. Capabilities & Deliverables</h2>
                    <p class="text-xs text-slate-500">Feature cards rendered on the individual service page.</p>
                </div>
                <button type="button" onclick="addRow('featuresList', 'feature')" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100 cursor-pointer">+ Add Capability</button>
            </div>
            <div id="featuresList" class="space-y-3">
                @foreach(old('features', $service->features ?? []) as $idx => $feat)
                    <div class="repeater-row p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row gap-3 items-start">
                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-3 w-full">
                            <input type="text" name="features[{{ $idx }}][title]" value="{{ $feat['title'] ?? '' }}" placeholder="Capability title" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold">
                            <input type="text" name="features[{{ $idx }}][description]" value="{{ $feat['description'] ?? '' }}" placeholder="Detailed description" class="sm:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <button type="button" onclick="this.closest('.repeater-row').remove()" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-2 py-2 cursor-pointer">Remove</button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Process Steps Repeater -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">6. Delivery Process Steps</h2>
                    <p class="text-xs text-slate-500">Step-by-step roadmap displayed on the individual service view.</p>
                </div>
                <button type="button" onclick="addRow('stepsList', 'step')" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100 cursor-pointer">+ Add Step</button>
            </div>
            <div id="stepsList" class="space-y-3">
                @foreach(old('process_steps', $service->process_steps ?? []) as $idx => $step)
                    <div class="repeater-row p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row gap-3 items-start">
                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-6 gap-3 w-full">
                            <input type="text" name="process_steps[{{ $idx }}][step]" value="{{ $step['step'] ?? '' }}" placeholder="01" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-bold text-center">
                            <input type="text" name="process_steps[{{ $idx }}][title]" value="{{ $step['title'] ?? '' }}" placeholder="Step Title" class="sm:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold">
                            <input type="text" name="process_steps[{{ $idx }}][description]" value="{{ $step['description'] ?? '' }}" placeholder="What happens in this stage" class="sm:col-span-3 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <button type="button" onclick="this.closest('.repeater-row').remove()" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-2 py-2 cursor-pointer">Remove</button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- FAQs Repeater -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">7. Service FAQs</h2>
                    <p class="text-xs text-slate-500">Expandable questions & answers specific to this service.</p>
                </div>
                <button type="button" onclick="addRow('faqsList', 'faq')" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100 cursor-pointer">+ Add FAQ</button>
            </div>
            <div id="faqsList" class="space-y-3">
                @foreach(old('faqs', $service->faqs ?? []) as $idx => $faq)
                    <div class="repeater-row p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row gap-3 items-start">
                        <div class="flex-1 space-y-2 w-full">
                            <input type="text" name="faqs[{{ $idx }}][question]" value="{{ $faq['question'] ?? '' }}" placeholder="Question" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold">
                            <textarea name="faqs[{{ $idx }}][answer]" rows="2" placeholder="Answer" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $faq['answer'] ?? '' }}</textarea>
                        </div>
                        <button type="button" onclick="this.closest('.repeater-row').remove()" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-2 py-2 cursor-pointer">Remove</button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Service CTA & SEO -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">8. Service Call-To-Action & SEO</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">CTA Banner Title</label>
                    <input type="text" name="cta_title" value="{{ old('cta_title', $service->cta_title) }}" placeholder="Ready to Get Started?" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">CTA Button Label</label>
                    <input type="text" name="cta_button_text" value="{{ old('cta_button_text', $service->cta_button_text) }}" placeholder="Request Consultation" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">CTA Subtitle</label>
                    <input type="text" name="cta_subtitle" value="{{ old('cta_subtitle', $service->cta_subtitle) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $service->meta_title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">SEO Meta Description</label>
                    <input type="text" name="meta_description" value="{{ old('meta_description', $service->meta_description) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">Cancel</a>
            <button type="submit" class="px-7 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-md transition cursor-pointer">
                {{ $isEdit ? 'Save Service Changes' : 'Create Service & Publish Page' }}
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    let rowCounter = 1000;
    function addRow(containerId, type) {
        rowCounter++;
        const container = document.getElementById(containerId);
        const div = document.createElement('div');
        div.className = 'repeater-row';

        if (type === 'highlight') {
            div.className += ' flex items-center gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200';
            div.innerHTML = `
                <input type="text" name="highlights[${rowCounter}][label]" placeholder="Label (e.g. Uptime)" class="w-1/2 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                <input type="text" name="highlights[${rowCounter}][value]" placeholder="Value (e.g. 99.99%)" class="w-1/2 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-bold">
                <button type="button" onclick="this.closest('.repeater-row').remove()" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-1.5 cursor-pointer">✕</button>
            `;
        } else if (type === 'feature') {
            div.className += ' p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row gap-3 items-start';
            div.innerHTML = `
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-3 w-full">
                    <input type="text" name="features[${rowCounter}][title]" placeholder="Capability title" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold">
                    <input type="text" name="features[${rowCounter}][description]" placeholder="Detailed description" class="sm:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="button" onclick="this.closest('.repeater-row').remove()" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-2 py-2 cursor-pointer">Remove</button>
            `;
        } else if (type === 'step') {
            div.className += ' p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row gap-3 items-start';
            div.innerHTML = `
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-6 gap-3 w-full">
                    <input type="text" name="process_steps[${rowCounter}][step]" placeholder="03" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-bold text-center">
                    <input type="text" name="process_steps[${rowCounter}][title]" placeholder="Step Title" class="sm:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold">
                    <input type="text" name="process_steps[${rowCounter}][description]" placeholder="What happens in this stage" class="sm:col-span-3 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="button" onclick="this.closest('.repeater-row').remove()" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-2 py-2 cursor-pointer">Remove</button>
            `;
        } else if (type === 'faq') {
            div.className += ' p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row gap-3 items-start';
            div.innerHTML = `
                <div class="flex-1 space-y-2 w-full">
                    <input type="text" name="faqs[${rowCounter}][question]" placeholder="Question" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold">
                    <textarea name="faqs[${rowCounter}][answer]" rows="2" placeholder="Answer" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <button type="button" onclick="this.closest('.repeater-row').remove()" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-2 py-2 cursor-pointer">Remove</button>
            `;
        }

        container.appendChild(div);
    }
</script>
@endpush
