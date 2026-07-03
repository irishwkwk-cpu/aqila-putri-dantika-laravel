@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-6 h-full">

        {{-- ── Row 1: Greeting + Stat Cards ────────────────────────────── --}}
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-5">
            {{-- Greeting --}}
            <div class="flex flex-col justify-center">
                <h1 class="text-3xl font-semibold text-ink-deep tracking-tight leading-tight">Dashboard</h1>
                <p class="text-[15px] text-slate mt-1">Selamat datang kembali, <span
                        class="font-medium text-ink">{{ Auth::user()->name }}</span>.</p>
            </div>

            {{-- Stat Cards --}}
            <div class="flex items-stretch gap-4 shrink-0">
                <div
                    class="flex items-center gap-4 px-6 py-4 bg-brand-yellow rounded-[16px] shadow-[rgba(5,0,56,0.08)_0px_4px_16px_0px] min-w-[140px]">
                    <div class="w-10 h-10 bg-primary/10 rounded-[10px] flex items-center justify-center shrink-0">
                        <i class="bi bi-people-fill text-primary text-[18px]"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-primary/60 leading-none mb-1">
                            Mahasiswa</p>
                        <p class="text-[36px] font-semibold text-primary leading-none tracking-tight">{{ $totalMahasiswa }}
                        </p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-4 px-6 py-4 bg-teal-light rounded-[16px] shadow-[rgba(5,0,56,0.08)_0px_4px_16px_0px] min-w-[140px]">
                    <div class="w-10 h-10 bg-primary/10 rounded-[10px] flex items-center justify-center shrink-0">
                        <i class="bi bi-mortarboard-fill text-primary text-[18px]"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-primary/60 leading-none mb-1">
                            Jurusan</p>
                        <p class="text-[36px] font-semibold text-primary leading-none tracking-tight">{{ $totalJurusan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Row 2: Program Studi + Tabel Terbaru ────────────────────── --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5 flex-1">

            {{-- Program Studi --}}
            @if($jurusanStats->count() > 0)
                <div
                    class="lg:col-span-2 bg-canvas border border-hairline rounded-[20px] overflow-hidden shadow-sm flex flex-col">
                    <div class="px-6 py-4 border-b border-hairline flex items-center justify-between">
                        <h2 class="text-[15px] font-semibold text-ink-deep">Per Program Studi</h2>
                        <span
                            class="text-[12px] text-steel font-medium px-2.5 py-1 bg-surface rounded-full">{{ $jurusanStats->count() }}
                            jurusan</span>
                    </div>
                    <div class="divide-y divide-hairline-soft flex-1">
                        @foreach($jurusanStats as $stat)
                            <div class="flex items-center justify-between px-6 py-4 hover:bg-surface-soft transition-colors">
                                <div>
                                    <p class="text-[14px] font-medium text-ink capitalize">{{ $stat->program_studi }}</p>
                                    <p class="text-[12px] text-steel mt-0.5">Program Studi</p>
                                </div>
                                <span class="text-[26px] font-semibold text-primary">{{ $stat->total }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Mahasiswa Terbaru --}}
            <div
                class="{{ $jurusanStats->count() > 0 ? 'lg:col-span-3' : 'lg:col-span-5' }} bg-canvas border border-hairline rounded-[20px] overflow-hidden shadow-sm flex flex-col">
                <div class="px-6 py-4 border-b border-hairline flex items-center justify-between shrink-0">
                    <h2 class="text-[15px] font-semibold text-ink-deep">Mahasiswa Terbaru</h2>
                    <a href="{{ route('mahasiswa.index') }}"
                        class="text-[13px] text-brand-blue font-medium hover:underline flex items-center gap-1">
                        Lihat semua <i class="bi bi-arrow-right text-[11px]"></i>
                    </a>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left">
                        <thead class="bg-surface-soft border-b border-hairline">
                            <tr>
                                <th class="px-6 py-3.5 text-[11px] font-semibold text-steel uppercase tracking-wider">Nama
                                </th>
                                <th class="px-6 py-3.5 text-[11px] font-semibold text-steel uppercase tracking-wider">NIM
                                </th>
                                <th class="px-6 py-3.5 text-[11px] font-semibold text-steel uppercase tracking-wider">
                                    Program Studi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline-soft">
                            @forelse($mahasiswaTerbaru as $mhs)
                                <tr class="hover:bg-surface-soft transition-colors">
                                    <td class="px-6 py-4 text-[14px] text-ink font-medium">{{ $mhs->nama }}</td>
                                    <td class="px-6 py-4 text-[14px] text-slate font-mono">{{ $mhs->nim }}</td>
                                    <td class="px-6 py-4 text-[14px] text-slate capitalize">{{ $mhs->program_studi }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-14 text-center">
                                        <i class="bi bi-inbox text-[32px] text-steel opacity-40 block mb-2.5"></i>
                                        <p class="text-[14px] text-steel">Belum ada data mahasiswa</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ── Row 3: Quick Actions ──────────────────────────────────────── --}}
        <div class="flex items-center gap-3 pb-2">
            <a href="{{ route('mahasiswa.create') }}"
                class="inline-flex items-center px-6 py-3 rounded-full bg-primary text-on-primary text-[14px] font-medium hover:bg-charcoal transition-colors shadow-sm">
                <i class="bi bi-plus-lg mr-2"></i> Tambah Mahasiswa
            </a>
            <a href="{{ route('mahasiswa.index') }}"
                class="inline-flex items-center px-6 py-3 rounded-full border border-hairline-strong text-ink text-[14px] font-medium hover:bg-surface transition-colors">
                <i class="bi bi-table mr-2"></i> Lihat Semua Data
            </a>
        </div>

    </div>
@endsection