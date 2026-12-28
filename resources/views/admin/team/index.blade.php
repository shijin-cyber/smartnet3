@extends('admin.layouts.app')

@section('title', 'Team Members')
@section('page_title', 'Leadership & Team Members (About Us)')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <p class="text-sm text-slate-600">Manage team profiles shown on the About Us page.</p>
        <a href="{{ route('admin.team.create') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm">+ Add Team Member</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse($members as $member)
            <div style="--stagger: {{ $loop->index }};" class="animate-enter admin-card-interactive admin-surface rounded-3xl bg-white border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-4">
                <div>
                    <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 mb-3">
                        @if($member->photo_path)
                            <img src="{{ \App\Models\SiteSetting::mediaUrl($member->photo_path) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">{{ $member->name }}</h3>
                    <p class="text-xs font-semibold text-indigo-600">{{ $member->role }}</p>
                    <p class="text-xs text-slate-500 mt-2 line-clamp-3">{{ $member->bio }}</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold {{ $member->is_active ? 'text-emerald-600' : 'text-slate-400' }}">{{ $member->is_active ? 'Active' : 'Hidden' }}</span>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.team.edit', $member) }}" class="text-xs font-bold text-indigo-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.team.destroy', $member) }}" method="POST" onsubmit="return confirm('Remove this team member?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white border border-slate-200 p-10 text-center text-sm text-slate-500">No team members yet.</div>
        @endforelse
    </div>
@endsection
