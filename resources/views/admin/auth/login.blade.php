<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — {{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#060913] flex items-center justify-center p-4 relative overflow-hidden">
    <div
        class="pointer-events-none absolute -top-24 -right-20 w-96 h-96 rounded-full bg-indigo-600/30 blur-3xl animate-float-orb">
    </div>
    <div class="pointer-events-none absolute -bottom-24 -left-20 w-96 h-96 rounded-full bg-cyan-500/25 blur-3xl animate-float-orb"
        style="animation-delay: -4s;"></div>

    <div class="relative z-10 w-full max-w-md animate-enter">
        <div class="text-center mb-7">
            @if(!empty($siteSettings['site_logo_dark']))
                <div class="inline-flex items-center justify-center rounded-2xl bg-white/95 px-4 py-2.5 shadow-lg mb-3">
                    <img src="{{ \App\Models\SiteSetting::mediaUrl($siteSettings['site_logo_dark']) }}" alt="Logo"
                        class="h-9 w-auto">
                </div>
            @else
                <h1 class="text-2xl font-extrabold text-white">{{ $siteSettings['site_name'] ?? 'Smartnet Informatics' }}
                </h1>
            @endif
            <p class="text-slate-400 text-xs font-semibold uppercase tracking-widest">CMS Studio • Admin Panel</p>
        </div>

        <div
            class="rounded-3xl bg-slate-900/75 backdrop-blur-2xl border border-white/10 p-8 shadow-[0_25px_70px_-15px_rgba(0,0,0,0.8)]">
            <h2 class="text-xl font-extrabold text-white mb-1">Welcome back</h2>
            <p class="text-sm text-slate-400 mb-6">Sign in to manage pages, services, images, header, footer &
                inquiries.</p>

            @if(session('status'))
                <div
                    class="mb-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 px-4 py-3 text-xs font-medium text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div
                    class="mb-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 px-4 py-3 text-xs font-medium text-rose-300">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email"
                        class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Email
                        Address</label>
                    <input id="email" type="email" name="email"
                        value="{{ old('email', 'admin@smartnetinformatics.com') }}" required autofocus
                        class="w-full rounded-2xl bg-slate-950/90 border border-white/10 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 outline-none transition">
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password"
                        class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Password</label>
                    <input id="password" type="password" name="password" required placeholder="••••••••"
                        class="w-full rounded-2xl bg-slate-950/90 border border-white/10 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 outline-none transition">
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                        <input type="checkbox" name="remember"
                            class="rounded border-slate-700 bg-slate-950 text-indigo-500 focus:ring-indigo-500">
                        Remember me
                    </label>
                    <a href="{{ route('home') }}"
                        class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 transition">← Back to Website</a>
                </div>

                <button type="submit"
                    class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-indigo-600 to-cyan-500 hover:opacity-95 hover:scale-[1.01] text-white font-extrabold text-sm shadow-lg shadow-indigo-600/30 transition cursor-pointer">
                    Sign In to CMS Studio →
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/10 text-xs text-slate-400 space-y-1">
                <div class="font-bold text-slate-300">Default Admin Credentials:</div>
                <div>Email: <code class="text-cyan-300">admin@smartnetinformatics.com</code></div>
                <div>Password: <code class="text-cyan-300">Admin@12345</code></div>
            </div>
        </div>
    </div>
</body>

</html>