@extends('admin.layouts.app')

@section('title', 'Inquiry Details')
@section('page_title', 'Inquiry from ' . $inquiry->name)

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">← Back to Inquiries</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="animate-enter admin-surface lg:col-span-2 rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">{{ $inquiry->subject ?: 'General Project Inquiry' }}</h2>
                    <p class="text-xs text-slate-500 mt-1">Submitted {{ $inquiry->created_at->format('d M Y, h:i A') }} ({{ $inquiry->created_at->diffForHumans() }})</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-indigo-50 text-indigo-700">{{ $inquiry->status }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-slate-50 rounded-xl p-4 border border-slate-200/70">
                <div>
                    <div class="text-xs text-slate-500">Name</div>
                    <div class="font-bold text-slate-900">{{ $inquiry->name }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Email</div>
                    <a href="mailto:{{ $inquiry->email }}" class="font-semibold text-indigo-600 hover:underline">{{ $inquiry->email }}</a>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Phone</div>
                    <div class="font-semibold text-slate-800">{{ $inquiry->phone ?: '—' }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Company</div>
                    <div class="font-semibold text-slate-800">{{ $inquiry->company ?: '—' }}</div>
                </div>
                @if($inquiry->service)
                    <div class="sm:col-span-2">
                        <div class="text-xs text-slate-500">Selected Service</div>
                        <div class="font-bold text-indigo-700">{{ $inquiry->service->title }}</div>
                    </div>
                @endif
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Message</h3>
                <div class="rounded-xl border border-slate-200 p-4 text-sm text-slate-800 whitespace-pre-line leading-relaxed">{{ $inquiry->message }}</div>
            </div>
        </div>

        <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 p-6 shadow-xs h-fit space-y-5">
            <h3 class="text-base font-bold text-slate-900">Manage Status & Notes</h3>
            <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Inquiry Status</label>
                    <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                        @foreach(['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $val => $lbl)
                            <option value="{{ $val }}" {{ $inquiry->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Internal Admin Notes</label>
                    <textarea name="admin_notes" rows="5" placeholder="Follow-up dates, quote number, etc." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold cursor-pointer">
                    Update Inquiry
                </button>
            </form>
        </div>
    </div>
@endsection
