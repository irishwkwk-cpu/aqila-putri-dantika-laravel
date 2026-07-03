@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-canvas flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-[440px]">
        <!-- Logo & Heading -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-brand-yellow rounded-[14px] mb-6 shadow-sm">
                <i class="bi bi-mortarboard-fill text-2xl text-primary"></i>
            </div>
            <h1 class="text-[28px] font-bold text-ink-deep tracking-tight mb-2">Buat Akun</h1>
            <p class="text-slate text-sm">Daftarkan akun baru ke sistem</p>
        </div>

        <!-- Card -->
        <div class="bg-canvas border border-hairline rounded-[24px] shadow-[rgba(5,0,56,0.08)_0px_4px_20px_0px] p-8">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-ink-deep">Nama Lengkap</label>
                    <input id="name"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autocomplete="name"
                           autofocus
                           placeholder="Nama Lengkap"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('name') ? 'border-coral-dark bg-coral-light/10' : 'border-hairline-strong' }} bg-canvas text-ink text-sm focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue transition-shadow placeholder:text-steel">
                    @error('name')
                        <p class="text-coral-dark text-xs font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-ink-deep">Alamat Email</label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           placeholder="nama@email.com"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('email') ? 'border-coral-dark bg-coral-light/10' : 'border-hairline-strong' }} bg-canvas text-ink text-sm focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue transition-shadow placeholder:text-steel">
                    @error('email')
                        <p class="text-coral-dark text-xs font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-ink-deep">Password</label>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('password') ? 'border-coral-dark bg-coral-light/10' : 'border-hairline-strong' }} bg-canvas text-ink text-sm focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue transition-shadow placeholder:text-steel">
                    @error('password')
                        <p class="text-coral-dark text-xs font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="space-y-2">
                    <label for="password-confirm" class="block text-sm font-medium text-ink-deep">Konfirmasi Password</label>
                    <input id="password-confirm"
                           type="password"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border border-hairline-strong bg-canvas text-ink text-sm focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue transition-shadow placeholder:text-steel">
                </div>

                <!-- Submit -->
                <button type="submit"
                        class="w-full py-3 rounded-full bg-primary text-on-primary text-[15px] font-semibold tracking-tight hover:bg-charcoal transition-colors hover:-translate-y-0.5 shadow-sm mt-2">
                    Daftar
                </button>
            </form>
        </div>

        <!-- Login Link -->
        <p class="text-center text-sm text-steel mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-brand-blue font-semibold hover:underline ml-1">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection

