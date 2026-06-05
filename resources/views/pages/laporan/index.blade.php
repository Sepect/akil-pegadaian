@extends('layouts.app')
@section('title', 'Laporan Mutasi')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Laporan Mutasi</h1>
            <p class="text-text-secondary">Log historis aktivitas keluar masuk kendaraan.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <form action="{{ route('laporan.index') }}" method="GET" class="flex gap-2 items-center bg-surface-container-low p-1 rounded-lg border border-surface-border">
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="h-[36px] px-2 rounded outline-none border border-surface-border bg-white text-sm">
                <span class="text-text-secondary text-sm">s/d</span>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="h-[36px] px-2 rounded outline-none border border-surface-border bg-white text-sm">
                <button type="submit" class="bg-surface-container border border-surface-border text-on-surface px-3 h-[36px] rounded font-medium hover:bg-surface-border transition-all flex items-center justify-center gap-1 text-sm">
                    <span class="material-symbols-outlined text-[18px]">filter_alt</span>
                    Filter
                </button>
                @if(request('start_date') || request('end_date'))
                    <a href="{{ route('laporan.index') }}" class="text-sm text-error-red hover:underline px-2">Reset</a>
                @endif
            </form>
            
            <a href="{{ route('laporan.export', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" class="bg-primary-container text-on-primary px-4 h-[44px] rounded-lg font-medium hover:bg-primary transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">picture_as_pdf</span>
                Export PDF
            </a>
        </div>
    </div>

    <div class="bg-surface-container-lowest border border-surface-border rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="border-b border-surface-border bg-surface-container-low text-text-secondary text-sm font-semibold uppercase tracking-wider">
                        <th class="p-4 whitespace-nowrap">Waktu</th>
                        <th class="p-4 whitespace-nowrap">SBG / Plat</th>
                        <th class="p-4 whitespace-nowrap">Aktivitas</th>
                        <th class="p-4 whitespace-nowrap">Petugas</th>
                        <th class="p-4 whitespace-nowrap">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border text-sm">
                    @forelse($logs as $log)
                    <tr class="hover:bg-surface-container-low transition-colors h-[56px]">
                        <td class="p-4 whitespace-nowrap text-text-secondary">{{ \Carbon\Carbon::parse($log->waktu_aksi)->translatedFormat('d M Y, H:i') }}</td>
                        <td class="p-4 font-semibold text-primary">
                            {{ $log->kendaraan->nomor_sbg ?? '-' }}<br>
                            <span class="text-text-secondary font-normal text-xs">{{ $log->kendaraan->nomor_polisi ?? '-' }}</span>
                        </td>
                        <td class="p-4">
                            @php
                                $bgColor = 'bg-surface-container';
                                $textColor = 'text-text-secondary';
                                if($log->aktivitas == 'Inbound') { $bgColor = 'bg-success-green/10'; $textColor = 'text-success-green'; }
                                elseif($log->aktivitas == 'Pindah Lokasi') { $bgColor = 'bg-info-blue/10'; $textColor = 'text-info-blue'; }
                                elseif(str_contains($log->aktivitas, 'Keluar')) { $bgColor = 'bg-error-red/10'; $textColor = 'text-error-red'; }
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md {{ $bgColor }} {{ $textColor }} font-medium">{{ $log->aktivitas }}</span>
                        </td>
                        <td class="p-4">{{ $log->user->nama_lengkap ?? 'Sistem' }}</td>
                        <td class="p-4 truncate max-w-[200px]">{{ $log->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-text-secondary">Tidak ada data laporan mutasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-surface-border">
            {{ $logs->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
