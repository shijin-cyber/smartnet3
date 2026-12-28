@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Testimonial' : 'Add Testimonial')
@section('page_title', $isEdit ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.testimonials.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">← Back to Testimonials</a>
    </div>

    <div class="animate-enter admin-surface max-w-2xl rounded-3xl bg-white border border-slate-200 p-6 shadow-xs">
        <form action="{{ $isEdit ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Client Name *</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Client Role</label>
                    <input type="text" name="client_role" value="{{ old('client_role', $testimonial->client_role) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Company Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $testimonial->company_name) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Star Rating (1–5)</label>
                    <select name="rating" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                        @for($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" {{ (int) old('rating', $testimonial->rating) === $r ? 'selected' : '' }}>{{ $r }} Stars</option>
                        @endfor
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Client Quote *</label>
                    <textarea name="quote" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('quote', $testimonial->quote) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="flex items-end gap-5 pb-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                        Active
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $testimonial->is_featured ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                        Featured
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold cursor-pointer">Save Testimonial</button>
            </div>
        </form>
    </div>
@endsection
