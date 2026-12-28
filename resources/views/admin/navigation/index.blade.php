@extends('admin.layouts.app')

@section('title', 'Header & Footer Menus')
@section('page_title', 'Header & Footer Navigation Manager')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add New Navigation Link -->
        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs h-fit">
            <h2 class="text-base font-bold text-slate-900 mb-1">Add Navigation Link</h2>
            <p class="text-xs text-slate-500 mb-5">Dynamically add links to the website header navbar or footer columns.</p>

            <form action="{{ route('admin.navigation.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Menu Location</label>
                    <select name="location" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-indigo-500 outline-none">
                        <option value="header">Header Navbar</option>
                        <option value="footer_quick">Footer — Quick Links</option>
                        <option value="footer_legal">Footer — Resources / Legal</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Link Label</label>
                    <input type="text" name="label" required placeholder="e.g. Services" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Destination URL</label>
                    <input type="text" name="url" required placeholder="/services or https://..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="0" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
                </div>

                <div class="flex items-center gap-4 pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-indigo-600">
                        Active
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="open_in_new_tab" value="1" class="rounded border-slate-300 text-indigo-600">
                        Open in new tab
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold transition cursor-pointer">
                    + Add Menu Item
                </button>
            </form>
        </div>

        <!-- Existing Menus -->
        <div class="lg:col-span-2 space-y-6">
            @foreach([
                ['title' => 'Header Navigation Bar', 'subtitle' => 'Primary links displayed in the top website header.', 'items' => $headerItems],
                ['title' => 'Footer — Quick Links Column', 'subtitle' => 'Main navigation links shown in the footer.', 'items' => $footerQuickItems],
                ['title' => 'Footer — Resources & Policies Column', 'subtitle' => 'Secondary links shown in the footer.', 'items' => $footerLegalItems],
            ] as $section)
                <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100">
                        <h3 class="text-sm font-bold text-slate-900">{{ $section['title'] }}</h3>
                        <p class="text-xs text-slate-500">{{ $section['subtitle'] }}</p>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse($section['items'] as $item)
                            <div class="p-4 flex flex-col sm:flex-row sm:items-center gap-3">
                                <form action="{{ route('admin.navigation.update', $item) }}" method="POST" class="flex-1 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
                                    @csrf
                                    @method('PUT')
                                    <div class="sm:col-span-4">
                                        <input type="text" name="label" value="{{ $item->label }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-800">
                                    </div>
                                    <div class="sm:col-span-4">
                                        <input type="text" name="url" value="{{ $item->url }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-mono text-slate-700">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <input type="number" name="sort_order" value="{{ $item->sort_order }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-slate-700" title="Order">
                                    </div>
                                    <div class="sm:col-span-2 flex items-center gap-2">
                                        <label class="inline-flex items-center gap-1 text-xs text-slate-700 cursor-pointer" title="Active">
                                            <input type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                                            On
                                        </label>
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-indigo-600 text-white text-xs font-semibold transition cursor-pointer">Save</button>
                                    </div>
                                </form>

                                <form action="{{ route('admin.navigation.destroy', $item) }}" method="POST" onsubmit="return confirm('Remove this navigation item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 text-xs font-semibold transition cursor-pointer">Delete</button>
                                </form>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-500">No links in this section yet.</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
