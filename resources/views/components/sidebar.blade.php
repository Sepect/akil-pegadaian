<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="h-screen w-[260px] flex flex-col fixed left-0 top-0 bg-surface-container-lowest border-r border-surface-border z-50 transition-transform duration-300 lg:translate-x-0 lg:static shrink-0">
    <div class="flex items-center justify-between py-stack-gap px-margin-page border-b border-surface-border gap-1">
        <div class="flex flex-col">
            <span class="font-headline-md text-headline-md font-bold text-primary">Pegadaian</span>
            <span class="font-body-md text-body-md text-text-secondary">{{ Auth::user()->nama_lengkap ?? 'Warehouse Admin' }}</span>
        </div>
        <button class="lg:hidden p-2 text-on-surface-variant rounded-lg hover:bg-surface-container flex items-center justify-center min-w-[44px] min-h-[44px]" @click="sidebarOpen = false">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    
    <nav class="flex flex-col flex-1 py-stack-gap overflow-y-auto w-full">
        <!-- Dashboard -->
        <a class="flex items-center gap-3 px-margin-page py-3 border-l-4 {{ request()->is('/') || request()->is('dashboard') ? 'border-primary bg-surface-container-low text-primary' : 'border-transparent text-on-surface-variant hover:bg-surface-container' }} font-bold cursor-pointer transition-all min-h-[44px]" href="/dashboard">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>
        
        @if(Auth::user()->role === 'Admin Gudang')
        <!-- Lokasi -->
        <a class="flex items-center gap-3 px-margin-page py-3 border-l-4 {{ request()->is('lokasi') ? 'border-primary bg-surface-container-low text-primary' : 'border-transparent text-on-surface-variant hover:bg-surface-container' }} font-bold cursor-pointer transition-all min-h-[44px]" href="/lokasi">
            <span class="material-symbols-outlined">location_on</span>
            <span>Master Lokasi</span>
        </a>
        <!-- Kendaraan -->
        <a class="flex items-center gap-3 px-margin-page py-3 border-l-4 {{ request()->is('kendaraan') ? 'border-primary bg-surface-container-low text-primary' : 'border-transparent text-on-surface-variant hover:bg-surface-container' }} font-bold cursor-pointer transition-all min-h-[44px]" href="/kendaraan">
            <span class="material-symbols-outlined">directions_car</span>
            <span>Data Kendaraan</span>
        </a>
        <!-- Inbound -->
        <a class="flex items-center gap-3 px-margin-page py-3 border-l-4 {{ request()->is('inbound') ? 'border-primary bg-surface-container-low text-primary' : 'border-transparent text-on-surface-variant hover:bg-surface-container' }} font-bold cursor-pointer transition-all min-h-[44px]" href="/inbound">
            <span class="material-symbols-outlined">inventory_2</span>
            <span>Inbound</span>
        </a>
        <!-- Scanner -->
        <a class="flex items-center gap-3 px-margin-page py-3 border-l-4 {{ request()->is('mutasi/scanner') ? 'border-primary bg-surface-container-low text-primary' : 'border-transparent text-on-surface-variant hover:bg-surface-container' }} font-bold cursor-pointer transition-all min-h-[44px]" href="/mutasi/scanner">
            <span class="material-symbols-outlined">barcode_scanner</span>
            <span>Scanner Mutasi</span>
        </a>
        <!-- Pengguna -->
        <a class="flex items-center gap-3 px-margin-page py-3 border-l-4 {{ request()->is('pengguna*') ? 'border-primary bg-surface-container-low text-primary' : 'border-transparent text-on-surface-variant hover:bg-surface-container' }} font-bold cursor-pointer transition-all min-h-[44px]" href="/pengguna">
            <span class="material-symbols-outlined">group</span>
            <span>Master Pengguna</span>
        </a>
        @endif

        <!-- Laporan -->
        <a class="flex items-center gap-3 px-margin-page py-3 border-l-4 {{ request()->is('laporan') ? 'border-primary bg-surface-container-low text-primary' : 'border-transparent text-on-surface-variant hover:bg-surface-container' }} font-bold cursor-pointer transition-all min-h-[44px]" href="/laporan">
            <span class="material-symbols-outlined">assessment</span>
            <span>Laporan</span>
        </a>
        <!-- Profil -->
        <a class="flex items-center gap-3 px-margin-page py-3 border-l-4 {{ request()->is('profil') ? 'border-primary bg-surface-container-low text-primary' : 'border-transparent text-on-surface-variant hover:bg-surface-container' }} font-bold cursor-pointer transition-all min-h-[44px]" href="/profil">
            <span class="material-symbols-outlined">person</span>
            <span>Profil</span>
        </a>
    </nav>
    
    <div class="flex flex-col py-stack-gap border-t border-surface-border">
        @auth
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-margin-page py-3 text-error-red hover:bg-error-container transition-all cursor-pointer min-h-[44px]">
                <span class="material-symbols-outlined">logout</span>
                <span>Logout</span>
            </button>
        </form>
        @endauth
        @guest
        <a class="flex items-center gap-3 px-margin-page py-3 text-primary hover:bg-primary-container transition-all cursor-pointer min-h-[44px]" href="/login">
            <span class="material-symbols-outlined">login</span>
            <span>Login</span>
        </a>
        @endguest
    </div>
</aside>
