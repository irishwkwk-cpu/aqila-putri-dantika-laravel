<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Mahasiswa') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=roobert-pro:400,500,600|noto-sans:400,500,600" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-sans text-ink antialiased">

@auth
{{-- ================================================================
     SIDEBAR LAYOUT (Authenticated)
     ================================================================ --}}

{{-- Mobile Overlay --}}
<div id="sidebar-overlay" class="fixed inset-0 bg-black/20 z-40 hidden md:hidden backdrop-blur-sm" onclick="toggleSidebar()"></div>

<div class="flex min-h-screen">

    {{-- ── SIDEBAR ──────────────────────────────────────────────────── --}}
    <aside id="sidebar"
           class="fixed top-0 left-0 h-screen w-[240px] bg-canvas border-r border-hairline-soft z-50 flex flex-col transition-transform duration-200 ease-out -translate-x-full md:translate-x-0">

        {{-- Brand --}}
        <div class="px-5 pt-6 pb-5 border-b border-hairline-soft">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">
                <div class="w-8 h-8 bg-brand-yellow rounded-[8px] flex items-center justify-center shrink-0 transition-transform group-hover:scale-105">
                    <i class="bi bi-mortarboard-fill text-[15px] text-primary"></i>
                </div>
                <div>
                    <p class="text-[15px] font-semibold text-ink-deep tracking-tight leading-tight">Sistem</p>
                    <p class="text-[11px] text-slate font-medium leading-tight">Mahasiswa</p>
                </div>
            </a>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto">
            {{-- Section label --}}
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-widest text-steel">Menu</p>

            <ul class="space-y-0.5">
                <li>
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-[8px] text-[14px] font-medium transition-colors
                              {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary' : 'text-slate hover:bg-surface hover:text-ink' }}">
                        <i class="bi bi-house-door{{ request()->routeIs('dashboard') ? '-fill' : '' }} text-[16px] w-5 text-center shrink-0"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('mahasiswa.index') }}"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-[8px] text-[14px] font-medium transition-colors
                              {{ request()->routeIs('mahasiswa.index') || request()->routeIs('mahasiswa.show') ? 'bg-primary text-on-primary' : 'text-slate hover:bg-surface hover:text-ink' }}">
                        <i class="bi bi-people{{ request()->routeIs('mahasiswa.index') || request()->routeIs('mahasiswa.show') ? '-fill' : '' }} text-[16px] w-5 text-center shrink-0"></i>
                        <span>Data Mahasiswa</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('mahasiswa.create') }}"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-[8px] text-[14px] font-medium transition-colors
                              {{ request()->routeIs('mahasiswa.create') || request()->routeIs('mahasiswa.edit') ? 'bg-primary text-on-primary' : 'text-slate hover:bg-surface hover:text-ink' }}">
                        <i class="bi bi-plus-circle{{ request()->routeIs('mahasiswa.create') || request()->routeIs('mahasiswa.edit') ? '-fill' : '' }} text-[16px] w-5 text-center shrink-0"></i>
                        <span>Tambah Mahasiswa</span>
                    </a>
                </li>
            </ul>
        </nav>

        {{-- User & Logout --}}
        <div class="px-3 py-4 border-t border-hairline-soft">
            <div class="flex items-center space-x-3 px-3 py-2.5 mb-1">
                <div class="w-7 h-7 rounded-full bg-surface-soft border border-hairline-strong flex items-center justify-center text-steel shrink-0">
                    <i class="bi bi-person-fill text-[13px]"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-medium text-ink-deep leading-tight truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
                    <p class="text-[11px] text-slate leading-tight">Admin</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-[8px] text-[14px] font-medium text-slate hover:bg-coral-light/30 hover:text-coral-dark transition-colors">
                    <i class="bi bi-box-arrow-right text-[16px] w-5 text-center shrink-0"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ── MAIN AREA ────────────────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col min-h-screen md:ml-[240px]">

        {{-- Mobile Top Bar --}}
        <header class="md:hidden sticky top-0 z-30 bg-canvas border-b border-hairline-soft h-[56px] flex items-center px-4 justify-between shadow-sm">
            <button onclick="toggleSidebar()" class="w-9 h-9 flex items-center justify-center rounded-[8px] hover:bg-surface transition-colors">
                <i class="bi bi-list text-[20px] text-ink"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                <div class="w-7 h-7 bg-brand-yellow rounded-[6px] flex items-center justify-center">
                    <i class="bi bi-mortarboard-fill text-[13px] text-primary"></i>
                </div>
                <span class="text-[15px] font-semibold text-ink-deep">Sistem Mahasiswa</span>
            </a>
            <a href="{{ route('mahasiswa.create') }}" class="w-9 h-9 flex items-center justify-center rounded-[8px] bg-primary text-on-primary hover:bg-charcoal transition-colors">
                <i class="bi bi-plus-lg text-[16px]"></i>
            </a>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-6 lg:p-8 pb-16 md:pb-8">
            @hasSection('header')
                <div class="mb-6">
                    @yield('header')
                </div>
            @endif
            @yield('content')
        </main>
    </div>

</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const isOpen = !sidebar.classList.contains('-translate-x-full');
    if (isOpen) {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    } else {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }
}
</script>

@else
{{-- ================================================================
     GUEST LAYOUT (Login / Register)
     ================================================================ --}}
<main class="min-h-screen bg-canvas">
    @yield('content')
</main>
@endauth

</body>
</html>
