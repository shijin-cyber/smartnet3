@extends('admin.layouts.app')

@section('title', 'Edit ' . $page->title . ' Page')
@section('page_title', 'Edit Page: ' . $page->title)

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <a href="{{ route('admin.pages.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">← Back to Pages</a>
        @php
            $previewUrl = match($page->slug) {
                'home' => route('home'),
                'about' => route('about'),
                'services' => route('services'),
                'gallery' => route('gallery'),
                'contact' => route('contact'),
                default => route('home'),
            };
        @endphp
        <a href="{{ $previewUrl }}" target="_blank" class="px-3.5 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100">
            View Live {{ $page->title }} Page ↗
        </a>
    </div>

    <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Hero Section -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-5">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Hero Banner & Primary Visual</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Page Title</label>
                    <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Hero Eyebrow Badge</label>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $page->hero_badge) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Hero Headline</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $page->hero_title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Hero Subtitle</label>
                    <textarea name="hero_subtitle" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('hero_subtitle', $page->hero_subtitle) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Primary Button Text</label>
                    <input type="text" name="hero_cta_text" value="{{ old('hero_cta_text', $page->hero_cta_text) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Primary Button URL</label>
                    <input type="text" name="hero_cta_url" value="{{ old('hero_cta_url', $page->hero_cta_url) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Secondary Button Text</label>
                    <input type="text" name="hero_secondary_cta_text" value="{{ old('hero_secondary_cta_text', $page->hero_secondary_cta_text) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Secondary Button URL</label>
                    <input type="text" name="hero_secondary_cta_url" value="{{ old('hero_secondary_cta_url', $page->hero_secondary_cta_url) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <x-admin.image-field name="hero_image" label="Hero Showcase / Banner Image" :current="$page->hero_image" />
                </div>
            </div>
        </div>

        <!-- Content Sections -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-5">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Content Sections & Images</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Section 1 Title</label>
                    <input type="text" name="section_1_title" value="{{ old('section_1_title', $page->section_1_title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Section 1 Eyebrow / Subtitle</label>
                    <input type="text" name="section_1_subtitle" value="{{ old('section_1_subtitle', $page->section_1_subtitle) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Section 1 Body Copy</label>
                    <textarea name="section_1_content" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('section_1_content', $page->section_1_content) }}</textarea>
                </div>
                @if(in_array($page->slug, ['home', 'about']))
                    <div class="md:col-span-2">
                        <x-admin.image-field name="section_1_image" label="Section 1 Feature Image" :current="$page->section_1_image" />
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Section 2 Title</label>
                    <input type="text" name="section_2_title" value="{{ old('section_2_title', $page->section_2_title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Section 2 Eyebrow / Subtitle</label>
                    <input type="text" name="section_2_subtitle" value="{{ old('section_2_subtitle', $page->section_2_subtitle) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Section 2 Body Copy</label>
                    <textarea name="section_2_content" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('section_2_content', $page->section_2_content) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Page-Specific Structured Blocks -->
        @php $extra = $page->extra_data ?? []; @endphp
        @if($page->slug === 'home')
            <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-5">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Home Key Metrics & Value Pillars</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Services Showcase Heading</label>
                        <input type="text" name="services_heading" value="{{ $extra['services_heading'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Services Showcase Subheading</label>
                        <input type="text" name="services_subheading" value="{{ $extra['services_subheading'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Hero Stats Strip (4 Metrics)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        @for($i = 0; $i < 4; $i++)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <input type="text" name="stats[{{ $i }}][value]" value="{{ $extra['stats'][$i]['value'] ?? '' }}" placeholder="150+" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm font-bold">
                                <input type="text" name="stats[{{ $i }}][label]" value="{{ $extra['stats'][$i]['label'] ?? '' }}" placeholder="Projects Delivered" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                            </div>
                        @endfor
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Why Choose Us Pillars</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @for($i = 0; $i < 3; $i++)
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <input type="text" name="pillars[{{ $i }}][title]" value="{{ $extra['pillars'][$i]['title'] ?? '' }}" placeholder="Pillar title" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm font-semibold">
                                <textarea name="pillars[{{ $i }}][description]" rows="2" placeholder="Description" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">{{ $extra['pillars'][$i]['description'] ?? '' }}</textarea>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        @elseif($page->slug === 'about')
            <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-5">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Mission, Vision & Core Values</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Our Mission</label>
                        <textarea name="mission" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ $extra['mission'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Our Vision</label>
                        <textarea name="vision" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ $extra['vision'] ?? '' }}</textarea>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">4 Core Values</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @for($i = 0; $i < 4; $i++)
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <input type="text" name="values[{{ $i }}][title]" value="{{ $extra['values'][$i]['title'] ?? '' }}" placeholder="Value title" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm font-semibold">
                                <textarea name="values[{{ $i }}][description]" rows="2" placeholder="Value description" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">{{ $extra['values'][$i]['description'] ?? '' }}</textarea>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        @elseif($page->slug === 'services')
            <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Services Page Extra Settings</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Process Banner Title</label>
                        <input type="text" name="process_banner_title" value="{{ $extra['process_banner_title'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Process Banner Subtitle</label>
                        <input type="text" name="process_banner_subtitle" value="{{ $extra['process_banner_subtitle'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>
            </div>
        @elseif($page->slug === 'contact')
            <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Contact Page Extra Settings</h2>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Response Time SLA Badge</label>
                    <input type="text" name="response_sla" value="{{ $extra['response_sla'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>
        @endif

        <!-- SEO Metadata -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">SEO Metadata</h2>
            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Meta Description</label>
                <textarea name="meta_description" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('meta_description', $page->meta_description) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-7 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-md transition cursor-pointer">
                Save {{ $page->title }} Page
            </button>
        </div>
    </form>
@endsection
