@extends('layouts.app')
@section('title', 'Master Lokasi')

@section('content')
<div class="flex flex-col gap-6" x-data="lokasiCrud()">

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

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Master Lokasi</h1>
            <p class="text-text-secondary">Kelola data blok dan area gudang.</p>
        </div>
        <button @click="openCreateModal()" class="bg-primary-container text-on-primary px-4 h-[44px] rounded-lg font-medium hover:bg-primary transition-all flex items-center justify-center gap-2">
            <span class="material-symbols-outlined">add</span>
            Tambah Lokasi
        </button>
    </div>

    <div class="bg-surface-container-lowest border border-surface-border rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="border-b border-surface-border bg-surface-container-low text-text-secondary text-sm font-semibold uppercase tracking-wider">
                        <th class="p-4 whitespace-nowrap">Kode Lokasi</th>
                        <th class="p-4 whitespace-nowrap">Nama Blok</th>
                        <th class="p-4 whitespace-nowrap">Kapasitas Maks</th>
                        <th class="p-4 whitespace-nowrap">Terisi</th>
                        <th class="p-4 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($lokasi as $lok)
                    <tr class="hover:bg-surface-container-low transition-colors h-[56px]">
                        <td class="p-4 font-semibold text-primary">{{ $lok->kode_lokasi }}</td>
                        <td class="p-4">{{ $lok->nama_blok }}</td>
                        <td class="p-4">{{ $lok->kapasitas }}</td>
                        <td class="p-4">
                            @php
                                $percent = $lok->kapasitas > 0 ? round(($lok->terisi / $lok->kapasitas) * 100) : 0;
                                $colorClass = $percent >= 90 ? 'text-error-red' : ($percent >= 70 ? 'text-warning-gold' : 'text-success-green');
                            @endphp
                            <span class="{{ $colorClass }} font-medium">{{ $lok->terisi }} ({{ $percent }}%)</span>
                        </td>
                        <td class="p-4 flex gap-2">
                            <button @click="openEditModal({{ $lok }})" class="text-info-blue hover:bg-info-blue/10 rounded-lg min-w-[44px] min-h-[44px] flex justify-center items-center transition-colors"><span class="material-symbols-outlined">edit</span></button>
                            <button @click="openDeleteModal({{ $lok->id_lokasi }})" class="text-error-red hover:bg-error-red/10 rounded-lg min-w-[44px] min-h-[44px] flex justify-center items-center transition-colors"><span class="material-symbols-outlined">delete</span></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-text-secondary">Tidak ada data lokasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modals -->
    <div x-cloak x-show="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
        <div class="bg-surface w-full max-w-md rounded-xl shadow-lg overflow-hidden" @click.away="closeModal()">
            <form :action="formAction" method="POST">
                @csrf
                <template x-if="isEdit">
                    @method('PUT')
                </template>

                <div class="p-4 border-b border-surface-border flex justify-between items-center">
                    <h2 class="font-bold text-lg" x-text="isEdit ? 'Edit Lokasi' : 'Tambah Lokasi'"></h2>
                    <button type="button" @click="closeModal()" class="text-text-secondary hover:text-on-surface">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                
                <div class="p-4 flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="font-medium text-sm">Kode Lokasi</label>
                        <input type="text" name="kode_lokasi" x-model="formData.kode_lokasi" class="w-full h-[44px] px-3 border border-surface-border rounded-lg outline-none focus:ring-2 focus:ring-primary" required>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-medium text-sm">Nama Blok</label>
                        <input type="text" name="nama_blok" x-model="formData.nama_blok" class="w-full h-[44px] px-3 border border-surface-border rounded-lg outline-none focus:ring-2 focus:ring-primary" required>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-medium text-sm">Kapasitas Maksimal</label>
                        <input type="number" name="kapasitas" x-model="formData.kapasitas" min="1" class="w-full h-[44px] px-3 border border-surface-border rounded-lg outline-none focus:ring-2 focus:ring-primary" required>
                    </div>
                </div>

                <div class="p-4 border-t border-surface-border flex justify-end gap-2 bg-surface-container-lowest">
                    <button type="button" @click="closeModal()" class="px-4 h-[44px] rounded-lg font-medium border border-surface-border hover:bg-surface-container transition-colors">Batal</button>
                    <button type="submit" class="px-4 h-[44px] rounded-lg font-medium bg-primary text-white hover:bg-primary/90 transition-colors">Simpan</button>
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
                    <h2 class="font-bold text-lg mb-2">Hapus Lokasi?</h2>
                    <p class="text-text-secondary text-sm">Tindakan ini tidak dapat dibatalkan. Pastikan lokasi ini kosong sebelum menghapus.</p>
                </div>
                <div class="p-4 flex gap-2">
                    <button type="button" @click="deleteModalOpen = false" class="flex-1 h-[44px] rounded-lg font-medium border border-surface-border hover:bg-surface-container transition-colors">Batal</button>
                    <button type="submit" class="flex-1 h-[44px] rounded-lg font-medium bg-error-red text-white hover:bg-error-red/90 transition-colors">Hapus</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('lokasiCrud', () => ({
        modalOpen: false,
        deleteModalOpen: false,
        isEdit: false,
        formAction: '{{ route('lokasi.store') }}',
        deleteAction: '',
        formData: {
            kode_lokasi: '',
            nama_blok: '',
            kapasitas: ''
        },
        openCreateModal() {
            this.isEdit = false;
            this.formAction = '{{ route('lokasi.store') }}';
            this.formData = { kode_lokasi: '', nama_blok: '', kapasitas: '' };
            this.modalOpen = true;
        },
        openEditModal(lokasi) {
            this.isEdit = true;
            this.formAction = `/lokasi/${lokasi.id_lokasi}`;
            this.formData = { 
                kode_lokasi: lokasi.kode_lokasi, 
                nama_blok: lokasi.nama_blok, 
                kapasitas: lokasi.kapasitas 
            };
            this.modalOpen = true;
        },
        closeModal() {
            this.modalOpen = false;
        },
        openDeleteModal(id) {
            this.deleteAction = `/lokasi/${id}`;
            this.deleteModalOpen = true;
        }
    }));
});
</script>
@endsection
