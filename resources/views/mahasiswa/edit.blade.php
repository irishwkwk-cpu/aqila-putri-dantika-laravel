@extends('layouts.app')

@section('header')
<div class="flex items-center space-x-4">
    <a href="{{ route('mahasiswa.index') }}" class="w-10 h-10 rounded-full flex items-center justify-center bg-surface-soft hover:bg-surface border border-hairline-soft text-slate transition-colors">
        <i class="bi bi-arrow-left text-lg"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-ink-deep tracking-tight mb-1">Edit Data Mahasiswa</h1>
        <p class="text-slate text-sm">Ubah data mahasiswa yang sudah ada di sistem</p>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-[800px] py-4">
    <div class="bg-surface rounded-[24px] border border-hairline shadow-sm overflow-hidden">
        <div class="p-6 md:p-8 border-b border-hairline bg-canvas">
            <h2 class="font-semibold text-ink-deep text-xl">Informasi Mahasiswa</h2>
            <p class="text-slate text-sm mt-1">Perbarui data yang diperlukan di bawah ini.</p>
        </div>
        
        <div class="p-6 md:p-8 bg-canvas">
            <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Grid Layout for Inputs -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- NIM -->
                    <div class="space-y-2">
                        <label for="nim" class="block text-sm font-medium text-ink-deep">
                            NIM <span class="text-coral-dark">*</span>
                        </label>
                        <input type="text" 
                               id="nim" 
                               name="nim" 
                               value="{{ old('nim', $mahasiswa->nim) }}" 
                               placeholder="Masukkan NIM"
                               required
                               class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nim') ? 'border-coral-dark bg-coral-light/10 focus:ring-coral-dark' : 'border-hairline-strong bg-canvas focus:ring-brand-blue' }} text-ink focus:outline-none focus:border-brand-blue focus:ring-1 transition-shadow placeholder:text-slate/60">
                        @error('nim')
                            <p class="text-coral-dark text-xs font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="space-y-2">
                        <label for="nama" class="block text-sm font-medium text-ink-deep">
                            Nama Lengkap <span class="text-coral-dark">*</span>
                        </label>
                        <input type="text" 
                               id="nama" 
                               name="nama" 
                               value="{{ old('nama', $mahasiswa->nama) }}" 
                               placeholder="Masukkan nama lengkap"
                               required
                               class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nama') ? 'border-coral-dark bg-coral-light/10 focus:ring-coral-dark' : 'border-hairline-strong bg-canvas focus:ring-brand-blue' }} text-ink focus:outline-none focus:border-brand-blue focus:ring-1 transition-shadow placeholder:text-slate/60">
                        @error('nama')
                            <p class="text-coral-dark text-xs font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-ink-deep">
                        Email (Opsional)
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', $mahasiswa->email) }}"
                           placeholder="contoh@email.com"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('email') ? 'border-coral-dark bg-coral-light/10 focus:ring-coral-dark' : 'border-hairline-strong bg-canvas focus:ring-brand-blue' }} text-ink focus:outline-none focus:border-brand-blue focus:ring-1 transition-shadow placeholder:text-slate/60">
                    @error('email')
                        <p class="text-coral-dark text-xs font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Program Studi -->
                    <div class="space-y-2">
                        <label for="program_studi" class="block text-sm font-medium text-ink-deep">
                            Program Studi <span class="text-coral-dark">*</span>
                        </label>
                        <input type="text" 
                               id="program_studi" 
                               name="program_studi" 
                               value="{{ old('program_studi', $mahasiswa->program_studi) }}" 
                               placeholder="Contoh: Sistem Informasi"
                               required
                               class="w-full px-4 py-3 rounded-xl border {{ $errors->has('program_studi') ? 'border-coral-dark bg-coral-light/10 focus:ring-coral-dark' : 'border-hairline-strong bg-canvas focus:ring-brand-blue' }} text-ink focus:outline-none focus:border-brand-blue focus:ring-1 transition-shadow placeholder:text-slate/60">
                        @error('program_studi')
                            <p class="text-coral-dark text-xs font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Semester -->
                    <div class="space-y-2 relative">
                        <label for="semester" class="block text-sm font-medium text-ink-deep">
                            Semester <span class="text-coral-dark">*</span>
                        </label>
                        <select id="semester" 
                                name="semester" 
                                required
                                class="w-full px-4 py-3 rounded-xl border {{ $errors->has('semester') ? 'border-coral-dark bg-coral-light/10 focus:ring-coral-dark' : 'border-hairline-strong bg-canvas focus:ring-brand-blue' }} text-ink focus:outline-none focus:border-brand-blue focus:ring-1 appearance-none transition-shadow">
                            <option value="">Pilih Semester</option>
                            @for($i = 1; $i <= 14; $i++)
                                <option value="{{ $i }}" {{ old('semester', $mahasiswa->semester) == $i ? 'selected' : '' }}>
                                    Semester {{ $i }}
                                </option>
                            @endfor
                        </select>
                        <i class="bi bi-chevron-down absolute right-4 top-[44px] text-slate pointer-events-none text-xs"></i>
                        @error('semester')
                            <p class="text-coral-dark text-xs font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-6 border-t border-hairline mt-8 flex flex-col-reverse sm:flex-row justify-end gap-3 sm:gap-4">
                    <a href="{{ route('mahasiswa.index') }}" class="w-full sm:w-auto px-6 py-3 rounded-full border border-hairline-strong text-ink text-[15px] font-medium transition-all hover:bg-surface text-center">
                        Batal
                    </a>
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-full bg-primary text-on-primary text-[15px] font-medium transition-all hover:bg-charcoal hover:-translate-y-0.5 shadow-sm text-center flex items-center justify-center">
                        <i class="bi bi-check2-circle mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
