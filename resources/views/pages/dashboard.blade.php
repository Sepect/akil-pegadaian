@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col gap-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="font-headline-lg text-3xl font-bold text-on-surface mb-1">Operational Overview</h1>
            <p class="font-body-md text-text-secondary">Real-time metrics for Gudang Terpadu.</p>
        </div>
        <a href="/mutasi/scanner" class="flex items-center justify-center gap-2 bg-primary-container text-on-primary px-6 h-[44px] rounded-lg font-body-md font-medium hover:bg-primary active:scale-95 transition-all shadow-sm">
            <span class="material-symbols-outlined">barcode_scanner</span>
            Quick Scan Inbound
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Metric 1 -->
        <div class="bg-surface-container-lowest border border-surface-border rounded-xl p-6 flex flex-col gap-4">
            <div class="flex justify-between items-start">
                <span class="font-label-caps text-xs font-semibold text-text-secondary uppercase tracking-wider">Kendaraan Masuk Hari Ini</span>
                <div class="p-2 bg-surface-container rounded-lg text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">local_shipping</span>
                </div>
            </div>
            <div>
                <div class="text-3xl font-bold text-on-surface">{{ number_format($kendaraanMasukHariIni) }}</div>
            </div>
        </div>

        <!-- Metric 2 -->
        <div class="bg-surface-container-lowest border border-surface-border rounded-xl p-6 flex flex-col gap-4">
            <div class="flex justify-between items-start">
                <span class="font-label-caps text-xs font-semibold text-text-secondary uppercase tracking-wider">Total Kendaraan</span>
                <div class="p-2 bg-surface-container rounded-lg text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">warehouse</span>
                </div>
            </div>
            <div>
                <div class="text-3xl font-bold text-on-surface">{{ number_format($totalKendaraan) }}</div>
                <div class="flex items-center gap-1 mt-1 text-text-secondary text-sm font-medium">
                    <span>Kapasitas Maks: {{ number_format($kapasitasMaks) }}</span>
                </div>
            </div>
        </div>

        <!-- Metric 3 (Progress Bar Kapasitas) -->
        <div class="bg-surface-container-lowest border border-surface-border rounded-xl p-6 flex flex-col gap-4">
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-on-surface">Kapasitas Blok Gudang</h2>
            </div>
            <div class="flex flex-col gap-4 overflow-y-auto max-h-[150px] pr-2">
                @foreach($lokasi as $lok)
                @php
                    $percentage = $lok->kapasitas > 0 ? round(($lok->terisi / $lok->kapasitas) * 100) : 0;
                    $colorClass = $percentage >= 80 ? 'bg-error-red' : ($percentage >= 50 ? 'bg-warning-gold' : 'bg-primary');
                    $textClass = $percentage >= 80 ? 'text-error-red' : ($percentage >= 50 ? 'text-warning-gold' : 'text-primary');
                @endphp
                <div>
                    <div class="flex justify-between items-center text-sm font-medium mb-1.5">
                        <span>{{ $lok->nama_blok }}</span>
                        <span class="{{ $textClass }} font-bold">{{ $percentage }}% Full</span>
                    </div>
                    <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                        <div class="{{ $colorClass }} h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
