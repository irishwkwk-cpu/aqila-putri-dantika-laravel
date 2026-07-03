@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-ink-deep tracking-tight mb-1">Data Mahasiswa</h1>
        <p class="text-slate text-sm">Total Mahasiswa: <span class="font-semibold text-ink">{{ $mahasiswas->count() }}</span></p>
    </div>
    <div>
        <a href="{{ route('mahasiswa.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-primary text-on-primary text-[15px] font-medium transition-all hover:bg-charcoal hover:-translate-y-0.5 shadow-sm">
            <i class="bi bi-plus-lg mr-2"></i> Tambah Mahasiswa
        </a>
    </div>
</div>
@endsection

@section('content')
@if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-teal-light text-teal-dark border border-teal-light/50 flex items-start">
            <i class="bi bi-check-circle-fill text-xl mr-3 mt-0.5"></i>
            <div>
                <h4 class="font-semibold">Berhasil!</h4>
                <p class="text-sm mt-1">{{ session('success') }}</p>
            </div>
            <button type="button" class="ml-auto text-teal-dark hover:opacity-70" onclick="this.parentElement.style.display='none'">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <div class="bg-surface rounded-2xl border border-hairline shadow-sm overflow-hidden">
        <!-- Header & Filter -->
        <div class="p-5 md:p-6 border-b border-hairline bg-canvas flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-semibold text-ink-deep text-lg">Daftar Semua Mahasiswa</h2>
            
            <form method="GET" action="{{ route('mahasiswa.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="relative">
                    <i class="bi bi-funnel absolute left-3 top-1/2 -translate-y-1/2 text-slate"></i>
                    <select name="program_studi" class="pl-10 pr-10 py-2.5 rounded-xl border border-hairline-strong bg-canvas text-sm font-medium text-ink focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue appearance-none min-w-[200px]" onchange="this.form.submit()">
                        <option value="">Semua Program Studi</option>
                        @foreach($programStudiList as $ps)
                            <option value="{{ $ps->program_studi }}" {{ request('program_studi') == $ps->program_studi ? 'selected' : '' }}>
                                {{ ucwords($ps->program_studi) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="bi bi-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate pointer-events-none text-xs"></i>
                </div>
                @if(request('program_studi'))
                    <a href="{{ route('mahasiswa.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-hairline-strong text-slate hover:text-ink hover:bg-surface text-sm font-medium transition-colors">
                        Reset Filter
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-soft border-b border-hairline">
                        <th class="px-6 py-4 text-xs font-semibold text-slate uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate uppercase tracking-wider">NIM</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate uppercase tracking-wider">Program Studi</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate uppercase tracking-wider">Semester</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline bg-canvas">
                    @forelse($mahasiswas as $index => $mahasiswa)
                        <tr class="hover:bg-surface-soft transition-colors group">
                            <td class="px-6 py-4 text-sm text-slate">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-ink-deep">{{ $mahasiswa->nim }}</td>
                            <td class="px-6 py-4 text-sm text-ink font-medium">{{ $mahasiswa->nama }}</td>
                            <td class="px-6 py-4 text-sm text-slate">{{ $mahasiswa->email ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-medium capitalize
                                    {{ $mahasiswa->program_studi == 'Sistem Informasi' ? 'bg-brand-blue/10 text-brand-blue' : 
                                      ($mahasiswa->program_studi == 'Informatika' ? 'bg-coral-light/30 text-coral-dark' : 
                                      'bg-teal-light/30 text-teal-dark') }}">
                                    {{ $mahasiswa->program_studi }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate">{{ $mahasiswa->semester }}</td>
                            <td class="px-6 py-4 text-sm text-right">
                                <div class="flex items-center justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="w-8 h-8 rounded-full bg-surface-soft flex items-center justify-center text-slate hover:text-brand-blue hover:bg-brand-blue/10 transition-colors" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $mahasiswa->nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-full bg-surface-soft flex items-center justify-center text-slate hover:text-coral-dark hover:bg-coral-light/30 transition-colors" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-surface-soft text-slate mb-4">
                                    <i class="bi bi-inbox text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-medium text-ink-deep mb-1">Tidak ada data</h3>
                                <p class="text-slate text-sm max-w-sm mx-auto">
                                    @if(request('program_studi'))
                                        Tidak ada mahasiswa di program studi "{{ ucwords(request('program_studi')) }}".
                                    @else
                                        Belum ada data mahasiswa yang ditambahkan ke dalam sistem.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination (if implemented) -->
        @if(method_exists($mahasiswas, 'hasPages') && $mahasiswas->hasPages())
        <div class="px-6 py-4 border-t border-hairline bg-canvas">
            {{ $mahasiswas->links() }}
        </div>
        @endif
    </div>
@endsection
