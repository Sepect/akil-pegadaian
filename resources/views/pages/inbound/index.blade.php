@extends('layouts.app')
@section('title', 'Inbound Kendaraan')

@section('content')
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Inbound Kendaraan</h1>
            <p class="text-text-secondary">Penerimaan barang jaminan dan cetak barcode.</p>
        </div>

        @if(session('success'))
            <div class="bg-success-green/10 text-success-green p-4 rounded-lg font-medium border border-success-green/20">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-error-red/10 text-error-red p-4 rounded-lg font-medium border border-error-red/20">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-error-red/10 text-error-red p-4 rounded-lg font-medium border border-error-red/20">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('inbound.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-surface-container-lowest border border-surface-border rounded-xl p-6 flex flex-col gap-5 shadow-sm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1">
                    <label class="font-medium text-sm">Nomor SBG</label>
                    <input type="text" name="nomor_sbg" value="{{ old('nomor_sbg') }}"
                        class="h-[44px] px-3 border border-surface-border rounded-lg focus:ring-2 focus:ring-primary outline-none"
                        placeholder="Masukkan SBG" required>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-medium text-sm">NIK Nasabah</label>
                    <input type="text" name="nik_nasabah" value="{{ old('nik_nasabah') }}" inputmode="numeric"
                        class="h-[44px] px-3 border border-surface-border rounded-lg focus:ring-2 focus:ring-primary outline-none"
                        placeholder="Masukkan NIK" required>
                </div>
                <div class="flex flex-col gap-1 sm:col-span-2">
                    <label class="font-medium text-sm">Nama Nasabah</label>
                    <input type="text" name="nama_nasabah" value="{{ old('nama_nasabah') }}"
                        class="h-[44px] px-3 border border-surface-border rounded-lg focus:ring-2 focus:ring-primary outline-none"
                        placeholder="Nama Lengkap" required>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-medium text-sm">Plat Nomor</label>
                    <input type="text" name="nomor_polisi" value="{{ old('nomor_polisi') }}"
                        class="h-[44px] px-3 border border-surface-border rounded-lg focus:ring-2 focus:ring-primary outline-none uppercase"
                        placeholder="B 1234 XYZ" required>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-medium text-sm">Merk / Tipe</label>
                    <input type="text" name="merk_tipe" value="{{ old('merk_tipe') }}"
                        class="h-[44px] px-3 border border-surface-border rounded-lg focus:ring-2 focus:ring-primary outline-none"
                        placeholder="Honda CRV" required>
                </div>
                <div class="flex flex-col gap-1 sm:col-span-2">
                    <label class="font-medium text-sm">Lokasi Penempatan</label>
                    <select name="lokasi_id"
                        class="h-[44px] px-3 border border-surface-border rounded-lg focus:ring-2 focus:ring-primary outline-none bg-white"
                        required>
                        <option value="">Pilih Blok</option>
                        @foreach($lokasi as $lok)
                            <option value="{{ $lok->id_lokasi }}" {{ old('lokasi_id') == $lok->id_lokasi ? 'selected' : '' }}>
                                {{ $lok->nama_blok }} (Sisa: {{ $lok->kapasitas - $lok->terisi }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-1 mt-2">
                <label class="font-medium text-sm">Upload Foto Fisik (Opsional)</label>
                <input type="file" name="foto_kendaraan" accept="image/*"
                    class="w-full text-sm text-text-secondary file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-container file:text-on-primary hover:file:bg-primary transition-colors cursor-pointer border border-surface-border rounded-lg p-2">
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-4 border-t border-surface-border pt-5">
                <a href="{{ route('dashboard') }}"
                    class="w-full sm:w-auto px-6 h-[44px] flex items-center justify-center border border-surface-border rounded-lg font-medium hover:bg-surface-container text-text-secondary transition-colors">Batal</a>
                <button type="submit"
                    class="w-full sm:w-auto px-6 h-[44px] bg-primary-container text-on-primary rounded-lg font-medium hover:bg-primary transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">print</span>
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection