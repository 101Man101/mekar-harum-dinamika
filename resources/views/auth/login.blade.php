<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - PT Mekar Harum Dinamika</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#131527] text-white flex items-center justify-center min-h-screen relative overflow-hidden selection:bg-white selection:text-[#131527]">

    <div class="absolute top-10 -left-20 w-[600px] h-[180px] bg-[#1a1c33] rounded-full -rotate-45 opacity-80 pointer-events-none"></div>
    <div class="absolute top-40 -left-40 w-[600px] h-[180px] bg-[#1a1c33] rounded-full -rotate-45 opacity-80 pointer-events-none"></div>
    
    <div class="absolute bottom-32 left-32 w-32 h-32 bg-[#1a1c33] rounded-full opacity-80 pointer-events-none"></div>

    <div class="absolute top-1/3 right-[-100px] w-[800px] h-[180px] bg-[#1a1c33] rounded-full -rotate-45 opacity-80 pointer-events-none"></div>
    <div class="absolute bottom-[-100px] right-[-200px] w-[800px] h-[180px] bg-[#1a1c33] rounded-full -rotate-45 opacity-80 pointer-events-none"></div>

    <div class="absolute top-20 left-40 text-[#2a2d4b] text-4xl font-black rotate-12 pointer-events-none">+</div>
    <div class="absolute top-40 left-32 text-[#2a2d4b] text-2xl font-black rotate-45 pointer-events-none">+</div>
    <div class="absolute bottom-1/3 right-32 text-[#2a2d4b] text-4xl font-black -rotate-12 pointer-events-none">+</div>

    <div class="w-full max-w-[420px] px-6 sm:px-0 z-10 relative">
        
        <div class="text-center mb-12 flex flex-col items-center justify-center">
            <div class="bg-transparent p-3 rounded-full shadow-lg">
                <img src="{{ asset('img/logo.png') }}" alt="Logo MHD" class="h-16 w-auto object-contain">
            </div>
            
            <h2 class="text-2xl font-black text-white tracking-tight leading-tight">Login Pegawai</h2>
            <p class="text-[10px] font-bold text-slate-400 mt-1.5 uppercase tracking-widest border-t border-slate-700/50 pt-2 inline-block">PT. Mekar Harum Dinamika</p>
        </div>

        <div class="bg-[#1f213a] rounded-2xl shadow-2xl p-8 mb-6 border border-white/5">
            
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                           class="w-full bg-[#2a2d4b] border-none rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-white/20 transition-all placeholder:text-slate-500" 
                           placeholder="hello@mekar.co.id" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-400 text-xs" />
                </div>

                <div>
                    <label for="password" class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" 
                           class="w-full bg-[#2a2d4b] border-none rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-white/20 transition-all placeholder:text-slate-500" 
                           placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-400 text-xs" />
                </div>

                <div class="pt-6 text-center">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 bg-white text-[#131527] font-black text-[11px] uppercase tracking-[0.2em] px-10 py-3.5 rounded-full hover:scale-105 hover:shadow-[0_0_20px_rgba(255,255,255,0.3)] transition-all">
                        Log In
                        {{-- <svg class="w-3.5 h-3.5 text-[#00a3ff]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg> --}}
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center">
            @if (Route::has('password.request'))
                <a class="text-[11px] font-bold text-slate-400 hover:text-white transition-colors uppercase tracking-widest border-b border-slate-600 hover:border-white pb-0.5" href="{{ route('password.request') }}">
                    Forgot Your Password?
                </a>
            @endif
        </div>

    </div>
</body>
</html>