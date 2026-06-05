@extends('layouts.app')

@section('title', 'Master Pengguna')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="font-headline-lg text-3xl font-bold text-on-surface mb-1">Master Pengguna</h1>
                <p class="font-body-md text-text-secondary">Kelola data pengguna dan administrator sistem.</p>
            </div>
            <a href="{{ route('pengguna.create') }}"
                class="flex items-center justify-center gap-2 bg-primary text-on-primary px-6 h-[44px] rounded-lg font-body-md font-bold hover:bg-primary/90 active:scale-95 transition-all shadow-sm">
                <span class="material-symbols-outlined">person_add</span>
                Tambah Admin
            </a>
        </div>

        @if(session('success'))
            <div class="bg-success-container text-on-success p-4 rounded-xl flex items-center gap-2">
                <span class="material-symbols-outlined">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-surface-container-lowest border border-surface-border rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-surface-border">
                            <th class="py-4 px-6 font-label-lg font-bold text-on-surface">Nama Lengkap</th>
                            <th class="py-4 px-6 font-label-lg font-bold text-on-surface">Email</th>
                            <th class="py-4 px-6 font-label-lg font-bold text-on-surface">Role</th>
                            <th class="py-4 px-6 font-label-lg font-bold text-on-surface text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($users as $user)
                            <tr class="hover:bg-surface-container-lowest transition-colors">
                                <td class="py-4 px-6 font-body-md text-on-surface">{{ $user->nama_lengkap }}</td>
                                <td class="py-4 px-6 font-body-md text-text-secondary">{{ $user->email }}</td>
                                <td class="py-4 px-6 font-body-md">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium text-info uppercase tracking-wider">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('pengguna.edit', $user->id_user) }}"
                                            class="p-2 text-on-surface-variant hover:bg-surface-container hover:text-primary rounded-lg transition-all"
                                            title="Edit">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </a>
                                        @if(Auth::user()->id_user !== $user->id_user)
                                            <form action="{{ route('pengguna.destroy', $user->id_user) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');"
                                                class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="p-2 text-on-surface-variant hover:bg-error-container hover:text-error-red rounded-lg transition-all"
                                                    title="Hapus">
                                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-text-secondary font-body-md">Belum ada data
                                    pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection