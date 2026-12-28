@extends('admin.layouts.app')

@section('title', 'Services & Individual Views')
@section('page_title', 'Services & Dynamic Individual Service Pages')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-sm text-slate-600">Create and customize services. Each service automatically gets its own dedicated dynamic view at <code class="text-xs bg-slate-200 px-1.5 py-0.5 rounded">/services/{slug}</code>.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm shrink-0 transition">
            + Add New Service
        </a>
    </div>

    <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 text-left">Service</th>
                        <th class="px-5 py-3.5 text-left">Category & View Style</th>
                        <th class="px-5 py-3.5 text-left">Order</th>
                        <th class="px-5 py-3.5 text-left">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($services as $service)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-14 h-10 rounded-lg bg-slate-900 overflow-hidden shrink-0 border border-slate-200">
                                        @if($service->card_image)
                                            <img src="{{ \App\Models\SiteSetting::mediaUrl($service->card_image) }}" alt="{{ $service->title }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 flex items-center gap-2">
                                            {{ $service->title }}
                                            @if($service->badge)
                                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-indigo-50 text-indigo-700">{{ $service->badge }}</span>
                                            @endif
                                        </div>
                                        <div class="text-xs font-mono text-slate-400">/services/{{ $service->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-xs font-semibold text-slate-700">{{ $service->category ?: 'General' }}</div>
                                <div class="text-[11px] text-slate-500 capitalize">View template: {{ $service->template_style }}</div>
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold text-slate-600">#{{ $service->sort_order }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $service->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $service->is_active ? 'Published' : 'Draft' }}
                                    </span>
                                    @if($service->is_featured)
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-cyan-100 text-cyan-800">Featured</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @if($service->is_active)
                                        <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">View ↗</a>
                                    @endif
                                    <a href="{{ route('admin.services.edit', $service) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete this service and its individual page?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 text-xs font-semibold transition cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">No services created yet. Click "+ Add New Service" to build your first dynamic service page.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
