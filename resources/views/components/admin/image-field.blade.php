@props([
    'name',
    'label',
    'current' => null,
    'hint' => 'Supports JPG, PNG, WebP, SVG up to 4MB.',
    'allowRemove' => true,
    'inputName' => null,
    'darkPreview' => false,
    'required' => false,
])

@php
    $fieldName = $inputName ?? $name;
    $previewUrl = \App\Models\SiteSetting::mediaUrl($current);
@endphp

<div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
    <div class="flex items-center justify-between gap-2 mb-3">
        <label for="{{ $name }}" class="block text-sm font-semibold text-slate-800">{{ $label }}</label>
        @if($allowRemove && $current)
            <label class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-600 cursor-pointer">
                <input type="checkbox" name="remove_{{ $name }}" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                Remove image
            </label>
        @endif
    </div>

    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
        <div class="w-32 h-20 rounded-lg border border-slate-200 overflow-hidden flex items-center justify-center shrink-0 {{ $darkPreview ? 'bg-slate-900' : 'bg-white' }}">
            @if($previewUrl)
                <img id="preview_{{ $name }}" src="{{ $previewUrl }}" alt="{{ $label }}" class="max-w-full max-h-full object-contain p-1">
            @else
                <img id="preview_{{ $name }}" src="" alt="" class="hidden max-w-full max-h-full object-contain p-1">
                <span id="empty_{{ $name }}" class="text-xs text-slate-400">No image</span>
            @endif
        </div>

        <div class="flex-1 w-full">
            <input
                type="file"
                id="{{ $name }}"
                name="{{ $fieldName }}"
                accept="image/*,.svg"
                @if($required && !$current) required @endif
                onchange="previewAdminImage(this, 'preview_{{ $name }}', 'empty_{{ $name }}')"
                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer"
            >
            <p class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
        </div>
    </div>
</div>
