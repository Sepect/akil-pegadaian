@extends('layouts.app')

@section('title', 'Tambah Admin')

@section('content')
<div class="flex flex-col gap-8">
    <div class="flex flex-col gap-2">
        <a href="{{ route('pengguna.index') }}" class="flex items-center gap-1 text-primary hover:underline font-body-sm w-fit">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Kembali ke Daftar Pengguna
        </a>
        <h1 class="font-headline-lg text-3xl font-bold text-on-surface mb-1">Tambah Admin Baru</h1>
        <p class="font-body-md text-text-secondary">Buat akun baru dengan hak akses administrator.</p>
    </div>

    <div class="bg-surface-container-lowest border border-surface-border rounded-xl p-6 w-full max-w-2xl">
        <form method="POST" action="{{ route('pengguna.store') }}" class="flex flex-col gap-6">
            @csrf

            <div class="flex flex-col gap-2">
                <label for="nama_lengkap" class="font-label-lg font-medium text-on-surface">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="h-[48px] px-4 rounded-lg border border-surface-border bg-surface-container-lowest focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all w-full" required autofocus>
                @error('nama_lengkap')
                    <span class="text-error-red text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="email" class="font-label-lg font-medium text-on-surface">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="h-[48px] px-4 rounded-lg border border-surface-border bg-surface-container-lowest focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all w-full" required>
                @error('email')
                    <span class="text-error-red text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="role" class="font-label-lg font-medium text-on-surface">Peran (Role)</label>
                <select id="role" name="role" class="h-[48px] px-4 rounded-lg border border-surface-border bg-surface-container-lowest focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all w-full" required>
                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih Peran</option>
                    <option value="Admin Gudang" {{ old('role') == 'Admin Gudang' ? 'selected' : '' }}>Admin</option>
                    <option value="Kepala Gudang" {{ old('role') == 'Kepala Gudang' ? 'selected' : '' }}>Kepala Gudang</option>
                </select>
                @error('role')
                    <span class="text-error-red text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="password" class="font-label-lg font-medium text-on-surface">Password</label>
                <input type="password" id="password" name="password" class="h-[48px] px-4 rounded-lg border border-surface-border bg-surface-container-lowest focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all w-full" required>
                @error('password')
                    <span class="text-error-red text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="password_confirmation" class="font-label-lg font-medium text-on-surface">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="h-[48px] px-4 rounded-lg border border-surface-border bg-surface-container-lowest focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all w-full" required>
            </div>

            <div class="flex justify-end pt-4 border-t border-surface-border gap-4">
                <a href="{{ route('pengguna.index') }}" class="h-[44px] px-6 rounded-lg bg-surface-container text-on-surface font-bold hover:bg-surface-border active:scale-95 transition-all flex items-center justify-center">Batal</a>
                <button type="submit" class="h-[44px] px-6 rounded-lg bg-primary text-on-primary font-bold hover:bg-primary/90 active:scale-95 transition-all">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection
