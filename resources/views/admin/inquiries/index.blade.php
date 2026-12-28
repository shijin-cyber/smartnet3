@extends('admin.layouts.app')

@section('title', 'Client Inquiries')
@section('page_title', 'Contact & Service Inquiries')

@section('content')
    <div class="mb-6 flex flex-wrap gap-2">
        @foreach(['all' => 'All', 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $key => $label)
            <a href="{{ route('admin.inquiries.index', ['status' => $key]) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $status === $key ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                {{ $label }} ({{ $counts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    <div class="animate-enter admin-surface rounded-3xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 text-left">Sender</th>
                        <th class="px-5 py-3.5 text-left">Subject / Service</th>
                        <th class="px-5 py-3.5 text-left">Status</th>
                        <th class="px-5 py-3.5 text-left">Received</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($inquiries as $inquiry)
                        <tr class="hover:bg-slate-50/70 transition {{ $inquiry->status === 'new' ? 'bg-cyan-50/30' : '' }}">
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $inquiry->name }}</div>
                                <div class="text-xs text-slate-500">{{ $inquiry->email }} {{ $inquiry->phone ? '• ' . $inquiry->phone : '' }}</div>
                                @if($inquiry->company)
                                    <div class="text-xs font-medium text-indigo-600">{{ $inquiry->company }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-800">{{ $inquiry->subject ?: 'General Inquiry' }}</div>
                                @if($inquiry->service)
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">{{ $inquiry->service->title }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase
                                    {{ $inquiry->status === 'new' ? 'bg-cyan-100 text-cyan-800' : ($inquiry->status === 'replied' ? 'bg-emerald-100 text-emerald-800' : ($inquiry->status === 'archived' ? 'bg-slate-200 text-slate-600' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ $inquiry->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500">{{ $inquiry->created_at->format('d M Y, h:i A') }}</td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100">Open</a>
                                    <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete this inquiry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 text-xs font-semibold cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">No inquiries matching this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $inquiries->links() }}
        </div>
    </div>
@endsection
