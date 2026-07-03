@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-canvas flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-[440px]">
        <!-- Logo & Heading -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-brand-yellow rounded-[14px] mb-6 shadow-sm">
                <i class="bi bi-mortarboard-fill text-2xl text-primary"></i>
            </div>
            <h1 class="text-[28px] font-bold text-ink-deep tracking-tight mb-2">Selamat Datang</h1>
            <p class="text-slate text-sm">Masuk ke Sistem Informasi Mahasiswa</p>
        </div>

        <!-- Card -->
        <div class="bg-canvas border border-hairline rounded-[24px] shadow-[rgba(5,0,56,0.08)_0px_4px_20px_0px] p-8">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-ink-deep">
                        Alamat Email
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           autofocus
                           placeholder="nama@email.com"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('email') ? 'border-coral-dark bg-coral-light/10' : 'border-hairline-strong' }} bg-canvas text-ink text-sm focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue transition-shadow placeholder:text-steel">
                    @error('email')
                        <p class="text-coral-dark text-xs font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-ink-deep">
                            Password
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-brand-blue hover:underline font-medium">
                                Lupa Password?
                            </a>
                        @endif
                    </div>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('password') ? 'border-coral-dark bg-coral-light/10' : 'border-hairline-strong' }} bg-canvas text-ink text-sm focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue transition-shadow placeholder:text-steel">
                    @error('password')
                        <p class="text-coral-dark text-xs font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center space-x-3">
                    <input class="w-4 h-4 rounded accent-primary cursor-pointer border-hairline-strong"
                           type="checkbox"
                           name="remember"
                           id="remember"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="text-sm text-slate cursor-pointer select-none" for="remember">
                        Ingat saya
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit"
                        class="w-full py-3 rounded-full bg-primary text-on-primary text-[15px] font-semibold tracking-tight hover:bg-charcoal transition-colors hover:-translate-y-0.5 shadow-sm mt-2">
                    Masuk
                </button>
            </form>
        </div>

        <!-- Register Link -->
        @if (Route::has('register'))
        <p class="text-center text-sm text-steel mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-brand-blue font-semibold hover:underline ml-1">Daftar sekarang</a>
        </p>
        @endif
    </div>
</div>
@endsection

