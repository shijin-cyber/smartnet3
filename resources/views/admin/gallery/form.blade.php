@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Gallery Item' : 'Upload Gallery Item')
@section('page_title', $isEdit ? 'Edit Gallery Item' : 'Add Gallery Item')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.gallery.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">← Back to Gallery</a>
    </div>

    <div class="animate-enter admin-surface max-w-3xl rounded-3xl bg-white border border-slate-200 p-6 shadow-xs">
        <form action="{{ $isEdit ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $item->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Category *</label>
                    <input type="text" name="category" value="{{ old('category', $item->category ?: 'Infrastructure') }}" required placeholder="Infrastructure / Web Platforms / Cloud & DevOps" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Caption / Project Notes</label>
                    <textarea name="caption" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('caption', $item->caption) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Alt Text (Accessibility & SEO)</label>
                    <input type="text" name="alt_text" value="{{ old('alt_text', $item->alt_text) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <x-admin.image-field name="image" label="Gallery Image" :current="$item->image_path" :allowRemove="false" :required="!$isEdit" />
                </div>
                <div class="md:col-span-2 flex flex-wrap gap-6 pt-1">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                        Active (Visible on Gallery page)
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $item->is_featured) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                        Featured on Home Page
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.gallery.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold cursor-pointer">
                    {{ $isEdit ? 'Update Gallery Item' : 'Upload to Gallery' }}
                </button>
            </div>
        </form>
    </div>
@endsection
