@extends('admin.layouts.app')

@section('title', 'Admin Account')
@section('page_title', 'Administrator Account Settings')

@section('content')
    <div class="animate-enter admin-surface max-w-xl rounded-3xl bg-white border border-slate-200 p-6 shadow-xs">
        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div class="pt-3 border-t border-slate-100">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Change Password (leave blank to keep current)</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">New Password</label>
                        <input type="password" name="password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold cursor-pointer">Update Account</button>
            </div>
        </form>
    </div>
@endsection
