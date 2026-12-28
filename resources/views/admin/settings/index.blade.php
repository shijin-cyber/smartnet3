@extends('admin.layouts.app')

@section('title', $groups[$activeGroup] . ' Settings')
@section('page_title', 'Global Site & Appearance Settings')

@section('content')
    <!-- Group Tabs -->
    <div class="mb-6 flex flex-wrap gap-2">
        @foreach($groups as $key => $label)
            <a href="{{ route('admin.settings.index', $key) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ $activeGroup === $key ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">{{ $groups[$activeGroup] }}</h2>
                <p class="text-xs text-slate-500">Changes saved here reflect immediately across the public website.</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="text-xs font-semibold text-indigo-600 hover:underline">Preview Live →</a>
        </div>

        <form action="{{ route('admin.settings.update', $activeGroup) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($settings as $setting)
                    @if($setting->type === 'image')
                        <div class="md:col-span-2">
                            <x-admin.image-field
                                :name="$setting->key"
                                :inputName="'settings[' . $setting->key . ']'"
                                :label="$setting->label"
                                :current="$setting->value"
                                :hint="$setting->description ?? 'Supports JPG, PNG, WebP, SVG.'"
                                :darkPreview="$setting->key === 'site_logo_dark'"
                            />
                        </div>
                    @elseif($setting->type === 'textarea')
                        <div class="md:col-span-2">
                            <label for="setting_{{ $setting->key }}" class="block text-sm font-semibold text-slate-800 mb-1.5">{{ $setting->label }}</label>
                            <textarea
                                id="setting_{{ $setting->key }}"
                                name="settings[{{ $setting->key }}]"
                                rows="3"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none"
                            >{{ old("settings.{$setting->key}", $setting->value) }}</textarea>
                            @if($setting->description)
                                <p class="mt-1 text-xs text-slate-500">{{ $setting->description }}</p>
                            @endif
                        </div>
                    @elseif($setting->type === 'boolean')
                        <div class="md:col-span-2 rounded-xl border border-slate-200 bg-slate-50/70 p-4 flex items-center justify-between gap-4">
                            <div>
                                <div class="text-sm font-semibold text-slate-800">{{ $setting->label }}</div>
                                @if($setting->description)
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $setting->description }}</p>
                                @endif
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="settings[{{ $setting->key }}]" value="0">
                                <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" class="sr-only peer" {{ old("settings.{$setting->key}", $setting->value) === '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>
                    @elseif($setting->type === 'color')
                        <div>
                            <label for="setting_{{ $setting->key }}" class="block text-sm font-semibold text-slate-800 mb-1.5">{{ $setting->label }}</label>
                            <div class="flex items-center gap-3">
                                <input
                                    type="color"
                                    id="picker_{{ $setting->key }}"
                                    value="{{ old("settings.{$setting->key}", $setting->value ?: '#4F46E5') }}"
                                    oninput="document.getElementById('setting_{{ $setting->key }}').value = this.value"
                                    class="h-10 w-14 rounded-lg border border-slate-300 cursor-pointer bg-white p-1"
                                >
                                <input
                                    type="text"
                                    id="setting_{{ $setting->key }}"
                                    name="settings[{{ $setting->key }}]"
                                    value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                    oninput="document.getElementById('picker_{{ $setting->key }}').value = this.value"
                                    class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono text-slate-800 focus:border-indigo-500 outline-none"
                                >
                            </div>
                            @if($setting->description)
                                <p class="mt-1 text-xs text-slate-500">{{ $setting->description }}</p>
                            @endif
                        </div>
                    @else
                        <div>
                            <label for="setting_{{ $setting->key }}" class="block text-sm font-semibold text-slate-800 mb-1.5">{{ $setting->label }}</label>
                            <input
                                type="{{ $setting->type === 'url' ? 'url' : 'text' }}"
                                id="setting_{{ $setting->key }}"
                                name="settings[{{ $setting->key }}]"
                                value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none"
                            >
                            @if($setting->description)
                                <p class="mt-1 text-xs text-slate-500">{{ $setting->description }}</p>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition cursor-pointer">
                    Save {{ $groups[$activeGroup] }}
                </button>
            </div>
        </form>
    </div>
@endsection
