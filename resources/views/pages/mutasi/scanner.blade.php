@extends('layouts.app')
@section('title', 'Scanner Mutasi')

@section('content')
<div class="flex flex-col items-center gap-6 max-w-2xl mx-auto py-8" x-data="scannerComponent()">
    <div class="text-center">
        <h1 class="text-3xl font-bold text-on-surface mb-2">Scanner Mutasi</h1>
        <p class="text-text-secondary">Scan barcode kendaraan menggunakan hardware scanner atau kamera.</p>
    </div>

    <!-- Very Prominent Scanner Input -->
    <div class="w-full bg-surface-container-lowest border-2 border-primary rounded-2xl p-8 flex flex-col items-center justify-center shadow-lg relative overflow-hidden">
        <div class="absolute inset-0 bg-primary/5 pointer-events-none"></div>
        <span class="material-symbols-outlined text-6xl text-primary mb-4">barcode_scanner</span>
        
        <!-- Auto-focused Input field -->
        <input type="text" 
               x-model="value"
               x-ref="scannerInput"
               @keydown.enter="processScan()"
               class="w-full max-w-md h-[60px] text-center text-xl tracking-widest font-bold border-2 border-primary rounded-xl focus:ring-4 focus:ring-primary/20 outline-none uppercase bg-white relative z-10 placeholder-text-secondary/50" 
               placeholder="SCAN BARCODE DI SINI" 
               autofocus>
        
        <p class="mt-4 text-sm text-primary font-medium flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-success-green animate-pulse"></span>
            Siap memindai... (Auto-focus aktif)
        </p>
        
        <!-- Mobile Camera Button -->
        <button type="button" @click="openCamera()" class="mt-6 w-full max-w-md h-[44px] flex items-center justify-center gap-2 bg-primary text-white rounded-lg font-bold shadow-md active:scale-95 transition-transform z-10 relative">
            <span class="material-symbols-outlined">photo_camera</span>
            Buka Kamera (Mobile)
        </button>
    </div>

    <!-- Camera Modal Overlay -->
    <div x-cloak x-show="cameraOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 px-4">
        <div class="bg-surface w-full max-w-md rounded-2xl overflow-hidden flex flex-col relative" @click.away="closeCamera()">
            <div class="flex justify-between items-center p-4 bg-primary text-white">
                <span class="font-bold">Scan Barcode via Kamera</span>
                <button @click="closeCamera()" class="p-1 rounded-full hover:bg-white/20 transition-colors flex items-center justify-center">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-4 flex-1 flex flex-col items-center">
                <!-- Reader container -->
                <div id="reader" class="w-full bg-black rounded-lg overflow-hidden" style="min-height: 300px;"></div>
                <p class="text-center text-sm text-text-secondary mt-4">Arahkan kamera perangkat ke barcode kendaraan.</p>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <div x-cloak x-show="errorMessage" class="w-full max-w-md bg-error-red/10 border border-error-red/20 text-error-red p-4 rounded-xl text-center font-medium">
        <span x-text="errorMessage"></span>
    </div>
    <div x-cloak x-show="successMessage" class="w-full max-w-md bg-success-green/10 border border-success-green/20 text-success-green p-4 rounded-xl text-center font-medium">
        <span x-text="successMessage"></span>
    </div>

    <!-- Loading state (Alpine) -->
    <div x-cloak x-show="loading" class="flex flex-col items-center gap-2 text-primary py-4">
        <span class="material-symbols-outlined animate-spin text-4xl">autorenew</span>
        <span class="font-medium">Memproses permintaan...</span>
    </div>

    <!-- Result Card (Shown after scan) -->
    <div x-cloak x-show="kendaraan" x-transition.opacity class="w-full bg-surface-container-lowest border border-surface-border rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 bg-success-green/10 border-b border-success-green/20 flex items-center gap-3 text-primary">
            <span class="material-symbols-outlined">check_circle</span>
            <span class="font-bold">Kendaraan Ditemukan</span>
        </div>
        <div class="p-6 flex flex-col gap-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-text-secondary mb-1">Nomor SBG</p>
                    <p class="font-bold text-on-surface text-lg" x-text="kendaraan?.nomor_sbg"></p>
                </div>
                <div>
                    <p class="text-text-secondary mb-1">Plat Nomor</p>
                    <p class="font-bold text-on-surface text-lg" x-text="kendaraan?.nomor_polisi"></p>
                </div>
                <div>
                    <p class="text-text-secondary mb-1">Lokasi Saat Ini</p>
                    <p class="font-bold text-on-surface text-lg" x-text="kendaraan?.lokasi?.nama_blok ?? '-'"></p>
                </div>
                <div>
                    <p class="text-text-secondary mb-1">Merk / Tipe</p>
                    <p class="font-bold text-on-surface text-lg" x-text="kendaraan?.merk_tipe"></p>
                </div>
                <!-- Foto Kendaraan -->
                <div class="sm:col-span-2" x-cloak x-show="kendaraan?.foto_kendaraan">
                    <p class="text-text-secondary mb-2">Foto Fisik Kendaraan</p>
                    <img :src="kendaraan?.foto_kendaraan ? '/' + kendaraan.foto_kendaraan : ''" alt="Foto Kendaraan" class="w-full max-h-48 object-cover rounded-xl border border-surface-border bg-surface-container">
                </div>
            </div>

            <div class="border-t border-surface-border pt-5">
                <label class="font-medium mb-3 block">Tindakan Mutasi</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <button @click="setMutasi('Pindah Lokasi')" :class="jenisMutasi === 'Pindah Lokasi' ? 'bg-primary/20 border-primary ring-2 ring-primary' : 'border-surface-border'" class="h-[44px] border text-primary rounded-lg font-medium hover:bg-primary/5 transition-colors">Pindah Lokasi</button>
                    <button @click="setMutasi('Keluar (Lunas)')" :class="jenisMutasi === 'Keluar (Lunas)' ? 'ring-2 ring-primary' : ''" class="h-[44px] bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-colors">Keluar (Lunas)</button>
                    <button @click="setMutasi('Keluar (Lelang)')" :class="jenisMutasi === 'Keluar (Lelang)' ? 'ring-2 ring-error-red' : ''" class="h-[44px] bg-error-red text-white rounded-lg font-medium hover:bg-error-red/90 transition-colors">Keluar (Lelang)</button>
                </div>
            </div>

            <!-- Pindah Lokasi Dropdown -->
            <div x-cloak x-show="jenisMutasi === 'Pindah Lokasi'" class="flex flex-col gap-1 mt-2">
                <label class="font-medium text-sm">Lokasi Tujuan</label>
                <select x-model="lokasiTujuanId" class="h-[44px] px-3 border border-surface-border rounded-lg focus:ring-2 focus:ring-primary outline-none bg-white">
                    <option value="">Pilih Blok Tujuan</option>
                    @foreach($lokasi as $lok)
                        <option value="{{ $lok->id_lokasi }}">{{ $lok->nama_blok }} (Sisa: {{ $lok->kapasitas - $lok->terisi }})</option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex flex-col gap-1 mt-2">
                <label class="font-medium text-sm">Keterangan Tambahan</label>
                <textarea x-model="keterangan" class="w-full border border-surface-border rounded-lg p-3 outline-none focus:ring-2 focus:ring-primary" rows="3" placeholder="Alasan mutasi atau nama pengambil..."></textarea>
            </div>
            
            <button @click="submitMutasi()" :disabled="!jenisMutasi || (jenisMutasi === 'Pindah Lokasi' && !lokasiTujuanId)" class="w-full h-[44px] bg-primary-container text-white font-bold rounded-lg hover:bg-primary transition-colors mt-2 text-lg disabled:opacity-50 disabled:cursor-not-allowed">
                Simpan Mutasi
            </button>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
function scannerComponent() {
    return {
        kendaraan: null,
        loading: false,
        value: '',
        errorMessage: '',
        successMessage: '',
        cameraOpen: false,
        html5QrcodeScanner: null,

        // Form State
        jenisMutasi: '',
        lokasiTujuanId: '',
        keterangan: '',
        
        processScan() {
            if (!this.value) return;
            this.loading = true;
            this.kendaraan = null;
            this.errorMessage = '';
            this.successMessage = '';
            
            fetch('/mutasi/check', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ barcode: this.value })
            })
            .then(response => response.json())
            .then(data => {
                this.loading = false;
                if (data.error) {
                    this.errorMessage = data.error;
                } else {
                    this.kendaraan = data;
                    // Reset form
                    this.jenisMutasi = '';
                    this.lokasiTujuanId = '';
                    this.keterangan = '';
                }
            })
            .catch(error => {
                this.loading = false;
                this.errorMessage = 'Terjadi kesalahan jaringan.';
            });
        },

        setMutasi(jenis) {
            this.jenisMutasi = jenis;
        },

        submitMutasi() {
            this.loading = true;
            this.errorMessage = '';
            
            fetch('/mutasi/process', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ 
                    kendaraan_id: this.kendaraan.id_kendaraan,
                    jenis_mutasi: this.jenisMutasi,
                    keterangan: this.keterangan,
                    lokasi_tujuan_id: this.lokasiTujuanId || null
                })
            })
            .then(response => response.json())
            .then(data => {
                this.loading = false;
                if (data.error) {
                    this.errorMessage = data.error;
                } else {
                    this.successMessage = data.success;
                    this.kendaraan = null;
                    this.value = '';
                    // refocus input
                    this.$refs.scannerInput.focus();
                }
            })
            .catch(error => {
                this.loading = false;
                this.errorMessage = 'Gagal menyimpan mutasi.';
            });
        },
        
        openCamera() {
            this.cameraOpen = true;
            // Tunggu modal selesai di-render sebelum inisialisasi library scanner
            setTimeout(() => this.initCamera(), 150);
        },
        
        closeCamera() {
            this.cameraOpen = false;
            if (this.html5QrcodeScanner) {
                this.html5QrcodeScanner.clear().catch(error => {
                    console.error("Gagal menghentikan scanner: ", error);
                });
                this.html5QrcodeScanner = null;
            }
        },
        
        initCamera() {
            if (!this.html5QrcodeScanner) {
                this.html5QrcodeScanner = new Html5QrcodeScanner(
                    "reader",
                    { fps: 10, qrbox: { width: 250, height: 100 } },
                    false // verbose
                );
                
                this.html5QrcodeScanner.render(
                    this.onScanSuccess.bind(this),
                    this.onScanFailure.bind(this)
                );
            }
        },
        
        onScanSuccess(decodedText, decodedResult) {
            this.value = decodedText;
            this.closeCamera();
            this.processScan();
        },
        
        onScanFailure(error) {
            // Biarkan saja
        }
    }
}
</script>

<style>
/* Styling tambahan untuk membersihkan default UI dari html5-qrcode */
#reader { border: none !important; }
#reader button {
    background-color: var(--color-primary, #007A33);
    color: white;
    padding: 8px 16px;
    border-radius: 8px;
    margin: 8px;
    font-weight: 500;
}
#reader select {
    padding: 8px;
    border-radius: 8px;
    margin: 8px;
    border: 1px solid #ccc;
    background: white;
}
#reader a { display: none; }
</style>
@endsection
