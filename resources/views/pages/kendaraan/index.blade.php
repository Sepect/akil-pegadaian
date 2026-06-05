@extends('layouts.app')
@section('title', 'Data Kendaraan')

@section('content')
@php
    $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
@endphp
<div class="flex flex-col gap-6" x-data="kendaraanCrud()">

    @if(session('success'))
        <div class="bg-success-green/10 text-success-green p-4 rounded-lg font-medium border border-success-green/20">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Data Kendaraan</h1>
            <p class="text-text-secondary">Kelola data seluruh jaminan kendaraan di gudang.</p>
        </div>
    </div>

    <div class="bg-surface-container-lowest border border-surface-border rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="border-b border-surface-border bg-surface-container-low text-text-secondary text-sm font-semibold uppercase tracking-wider">
                        <th class="p-4 whitespace-nowrap">Foto</th>
                        <th class="p-4 whitespace-nowrap">No. SBG</th>
                        <th class="p-4 whitespace-nowrap">Nasabah</th>
                        <th class="p-4 whitespace-nowrap">Kendaraan</th>
                        <th class="p-4 whitespace-nowrap">Lokasi</th>
                        <th class="p-4 whitespace-nowrap">Status</th>
                        <th class="p-4 whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border text-sm">
                    @forelse($kendaraan as $kend)
                    <tr class="hover:bg-surface-container-low transition-colors h-[64px]">
                        <td class="p-4">
                            @if($kend->foto_kendaraan)
                                <img src="{{ asset($kend->foto_kendaraan) }}" alt="Foto" class="w-16 h-16 object-cover rounded-lg border border-surface-border cursor-pointer hover:opacity-80 transition-opacity" @click="openPhotoModal('{{ asset($kend->foto_kendaraan) }}')" title="Perbesar Foto">
                            @else
                                <div class="w-16 h-16 bg-surface-container rounded-lg border border-surface-border flex items-center justify-center text-text-secondary" title="Tidak ada foto">
                                    <span class="material-symbols-outlined text-[24px]">no_photography</span>
                                </div>
                            @endif
                        </td>
                        <td class="p-4 font-semibold text-primary">{{ $kend->nomor_sbg }}</td>
                        <td class="p-4">
                            <span class="font-medium text-on-surface">{{ $kend->nama_nasabah }}</span><br>
                            <span class="text-text-secondary text-xs">{{ $kend->nik_nasabah }}</span>
                        </td>
                        <td class="p-4">
                            <span class="font-medium text-on-surface">{{ $kend->merk_tipe }}</span><br>
                            <span class="text-text-secondary text-xs">{{ $kend->nomor_polisi }}</span>
                        </td>
                        <td class="p-4">
                            <span class="font-medium">{{ $kend->lokasi->nama_blok ?? '-' }}</span>
                        </td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md {{ $kend->status == 'Gudang' ? 'bg-success-green/10 text-success-green' : 'bg-surface-container text-text-secondary' }} font-medium">{{ $kend->status }}</span>
                        </td>
                        <td class="p-4 flex justify-end gap-2 items-center h-[64px]">
                            @php
                                $barcodeBase64 = base64_encode($generator->getBarcode($kend->nomor_sbg, $generator::TYPE_CODE_128, 2, 60));
                            @endphp
                            <button @click="openBarcodeModal('{{ $kend->nomor_sbg }}', '{{ $barcodeBase64 }}')" class="text-primary hover:bg-primary/10 rounded-lg min-w-[40px] min-h-[40px] flex justify-center items-center transition-colors" title="Lihat Barcode">
                                <span class="material-symbols-outlined text-[20px]">qr_code</span>
                            </button>
                            <button @click="openEditModal({{ $kend }})" class="text-info-blue hover:bg-info-blue/10 rounded-lg min-w-[40px] min-h-[40px] flex justify-center items-center transition-colors" title="Edit Data">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </button>
                            <button @click="openDeleteModal({{ $kend->id_kendaraan }})" class="text-error-red hover:bg-error-red/10 rounded-lg min-w-[40px] min-h-[40px] flex justify-center items-center transition-colors" title="Hapus Data">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-text-secondary">Tidak ada data kendaraan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-surface-border">
            {{ $kendaraan->links() }}
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-cloak x-show="editModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
        <div class="bg-surface w-full max-w-lg rounded-xl shadow-lg overflow-hidden" @click.away="editModalOpen = false">
            <form :action="editAction" method="POST">
                @csrf
                @method('PUT')
                <div class="p-4 border-b border-surface-border flex justify-between items-center bg-primary text-white">
                    <h2 class="font-bold text-lg">Edit Kendaraan</h2>
                    <button type="button" @click="editModalOpen = false" class="text-white hover:text-white/80">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1 sm:col-span-2">
                        <label class="font-medium text-sm">Nama Nasabah</label>
                        <input type="text" name="nama_nasabah" x-model="formData.nama_nasabah" class="h-[44px] px-3 border border-surface-border rounded-lg outline-none focus:ring-2 focus:ring-primary" required>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-medium text-sm">NIK Nasabah</label>
                        <input type="text" name="nik_nasabah" x-model="formData.nik_nasabah" class="h-[44px] px-3 border border-surface-border rounded-lg outline-none focus:ring-2 focus:ring-primary" required>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-medium text-sm">Plat Nomor</label>
                        <input type="text" name="nomor_polisi" x-model="formData.nomor_polisi" class="h-[44px] px-3 border border-surface-border rounded-lg outline-none focus:ring-2 focus:ring-primary uppercase" required>
                    </div>
                    <div class="flex flex-col gap-1 sm:col-span-2">
                        <label class="font-medium text-sm">Merk / Tipe</label>
                        <input type="text" name="merk_tipe" x-model="formData.merk_tipe" class="h-[44px] px-3 border border-surface-border rounded-lg outline-none focus:ring-2 focus:ring-primary" required>
                    </div>
                </div>

                <div class="p-4 border-t border-surface-border flex justify-end gap-2 bg-surface-container-lowest">
                    <button type="button" @click="editModalOpen = false" class="px-4 h-[44px] rounded-lg font-medium border border-surface-border hover:bg-surface-container transition-colors">Batal</button>
                    <button type="submit" class="px-4 h-[44px] rounded-lg font-medium bg-primary text-white hover:bg-primary/90 transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div x-cloak x-show="deleteModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
        <div class="bg-surface w-full max-w-sm rounded-xl shadow-lg overflow-hidden" @click.away="deleteModalOpen = false">
            <form :action="deleteAction" method="POST">
                @csrf
                @method('DELETE')
                <div class="p-6 text-center flex flex-col items-center">
                    <span class="material-symbols-outlined text-4xl text-error-red mb-4">warning</span>
                    <h2 class="font-bold text-lg mb-2">Hapus Kendaraan?</h2>
                    <p class="text-text-secondary text-sm">Tindakan ini tidak dapat dibatalkan. Menghapus data akan mengosongkan kapasitas pada blok terkait.</p>
                </div>
                <div class="p-4 flex gap-2">
                    <button type="button" @click="deleteModalOpen = false" class="flex-1 h-[44px] rounded-lg font-medium border border-surface-border hover:bg-surface-container transition-colors">Batal</button>
                    <button type="submit" class="flex-1 h-[44px] rounded-lg font-medium bg-error-red text-white hover:bg-error-red/90 transition-colors">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Barcode Modal -->
    <div x-cloak x-show="barcodeModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
        <div class="bg-surface w-full max-w-sm rounded-xl shadow-lg overflow-hidden" @click.away="barcodeModalOpen = false">
            <div class="p-4 border-b border-surface-border flex justify-between items-center">
                <h2 class="font-bold text-lg">Barcode Label</h2>
                <button @click="barcodeModalOpen = false" class="text-text-secondary hover:text-on-surface">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-8 flex flex-col items-center justify-center bg-white" id="printable-barcode">
                <img :src="'data:image/png;base64,' + currentBarcodeBase64" alt="Barcode" class="w-full max-w-[250px] h-[80px] object-cover mb-2" style="image-rendering: pixelated;">
                <span class="font-mono text-xl font-bold tracking-widest text-black" x-text="currentSbg"></span>
            </div>
            <div class="p-4 border-t border-surface-border flex gap-2">
                <button @click="printBarcode()" class="w-full h-[44px] rounded-lg font-medium bg-primary text-white hover:bg-primary/90 transition-colors flex justify-center items-center gap-2">
                    <span class="material-symbols-outlined">print</span> Cetak Barcode
                </button>
            </div>
        </div>
    </div>

    <!-- Photo Modal -->
    <div x-cloak x-show="photoModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 px-4">
        <div class="relative w-full max-w-2xl" @click.away="photoModalOpen = false">
            <button @click="photoModalOpen = false" class="absolute -top-10 right-0 text-white hover:text-white/80 transition-colors">
                <span class="material-symbols-outlined text-3xl">close</span>
            </button>
            <img :src="currentPhoto" alt="Foto Fisik" class="w-full h-auto max-h-[80vh] object-contain bg-black rounded-lg shadow-2xl">
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('kendaraanCrud', () => ({
        editModalOpen: false,
        deleteModalOpen: false,
        barcodeModalOpen: false,
        photoModalOpen: false,
        
        editAction: '',
        deleteAction: '',
        
        currentSbg: '',
        currentBarcodeBase64: '',
        currentPhoto: '',
        
        formData: {
            nik_nasabah: '',
            nama_nasabah: '',
            nomor_polisi: '',
            merk_tipe: '',
            lokasi_id: ''
        },
        
        openEditModal(kendaraan) {
            this.editAction = `/kendaraan/${kendaraan.id_kendaraan}`;
            this.formData = { 
                nik_nasabah: kendaraan.nik_nasabah, 
                nama_nasabah: kendaraan.nama_nasabah, 
                nomor_polisi: kendaraan.nomor_polisi, 
                merk_tipe: kendaraan.merk_tipe, 
                lokasi_id: kendaraan.lokasi_id 
            };
            this.editModalOpen = true;
        },
        
        openDeleteModal(id) {
            this.deleteAction = `/kendaraan/${id}`;
            this.deleteModalOpen = true;
        },
        
        openBarcodeModal(sbg, base64) {
            this.currentSbg = sbg;
            this.currentBarcodeBase64 = base64;
            this.barcodeModalOpen = true;
        },
        
        openPhotoModal(url) {
            this.currentPhoto = url;
            this.photoModalOpen = true;
        },
        
        printBarcode() {
            const printContent = document.getElementById('printable-barcode').innerHTML;
            const originalContents = document.body.innerHTML;
            
            const printStyle = `
                <style>
                    @media print {
                        @page { size: auto; margin: 0; }
                        body { margin: 0; padding: 20px; text-align: center; font-family: monospace; width: 100%; display: flex; justify-content: center; }
                        .print-wrapper { width: 100%; max-width: 300px; display: flex; flex-direction: column; align-items: center; justify-content: center; }
                        img { max-width: 100%; height: auto; max-height: 80px; image-rendering: pixelated; }
                        span { font-size: 20px; font-weight: bold; margin-top: 10px; display: block; letter-spacing: 2px; }
                    }
                </style>
            `;
            
            document.body.innerHTML = printStyle + `<div class="print-wrapper">${printContent}</div>`;
            window.print();
            document.body.innerHTML = originalContents;
            window.location.reload(); 
        }
    }));
});
</script>
@endsection
