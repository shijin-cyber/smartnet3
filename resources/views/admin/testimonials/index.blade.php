@extends('admin.layouts.app')

@section('title', 'Client Testimonials')
@section('page_title', 'Client Testimonials')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <p class="text-sm text-slate-600">Manage client reviews shown on the Home & About pages.</p>
        <a href="{{ route('admin.testimonials.create') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm">+ Add Testimonial</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @forelse($testimonials as $item)
            <div style="--stagger: {{ $loop->index }};" class="animate-enter admin-card-interactive admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs flex flex-col justify-between gap-4">
                <div>
                    <div class="text-amber-400 text-sm mb-2">{{ str_repeat('★', $item->rating) }}</div>
                    <p class="text-xs text-slate-600 italic leading-relaxed">“{{ $item->quote }}”</p>
                    <div class="mt-4">
                        <div class="text-sm font-bold text-slate-900">{{ $item->client_name }}</div>
                        <div class="text-xs text-slate-500">{{ $item->client_role }} {{ $item->company_name ? '• ' . $item->company_name : '' }}</div>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold {{ $item->is_active ? 'text-emerald-600' : 'text-slate-400' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</span>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.testimonials.edit', $item) }}" class="text-xs font-bold text-indigo-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this testimonial?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white border border-slate-200 p-10 text-center text-sm text-slate-500">No testimonials yet.</div>
        @endforelse
    </div>
@endsection
