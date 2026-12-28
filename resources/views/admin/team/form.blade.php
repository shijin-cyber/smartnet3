@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Team Member' : 'Add Team Member')
@section('page_title', $isEdit ? 'Edit Team Member' : 'Add Team Member')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.team.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">← Back to Team</a>
    </div>

    <div class="animate-enter admin-surface max-w-2xl rounded-3xl bg-white border border-slate-200 p-6 shadow-xs">
        <form action="{{ $isEdit ? route('admin.team.update', $member) : route('admin.team.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $member->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Role / Title *</label>
                    <input type="text" name="role" value="{{ old('role', $member->role) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Short Bio</label>
                    <textarea name="bio" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('bio', $member->bio) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">LinkedIn URL</label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $member->linkedin_url) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <x-admin.image-field name="photo" label="Profile Photo" :current="$member->photo_path" />
                </div>
                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $member->is_active ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                        Active on About Us Page
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.team.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold cursor-pointer">Save Member</button>
            </div>
        </form>
    </div>
@endsection
