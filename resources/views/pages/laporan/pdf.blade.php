<!DOCTYPE html>
<html>
<head>
    <title>Laporan Mutasi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .mb-2 { margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="text-center mb-2">
        <h2>Laporan Mutasi Kendaraan</h2>
        @if($startDate && $endDate)
            <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
        @else
            <p>Periode: Semua Waktu</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>Nomor SBG</th>
                <th>Plat Nomor</th>
                <th>Aktivitas</th>
                <th>Petugas</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $index => $log)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($log->waktu_aksi)->format('d/m/Y H:i') }}</td>
                <td>{{ $log->kendaraan->nomor_sbg ?? '-' }}</td>
                <td>{{ $log->kendaraan->nomor_polisi ?? '-' }}</td>
                <td>{{ $log->aktivitas }}</td>
                <td>{{ $log->user->nama_lengkap ?? 'Sistem' }}</td>
                <td>{{ $log->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
