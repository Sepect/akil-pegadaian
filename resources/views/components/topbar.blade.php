<header
    class="flex justify-between items-center w-full px-margin-page h-[64px] z-30 bg-surface border-b border-surface-border shrink-0">
    <div class="flex items-center gap-4">
        <button @click="sidebarOpen = true"
            class="lg:hidden p-2 -ml-2 text-on-surface-variant rounded-lg hover:bg-surface-container active:scale-95 transition-transform min-w-[44px] min-h-[44px] flex items-center justify-center">
            <span class="material-symbols-outlined">menu</span>
        </button>
        <span class="font-headline-md text-headline-md text-primary font-bold hidden sm:block">Monitoring Jaminan</span>
    </div>
    <div class="flex items-center gap-3">
        <div
            class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-surface-container-low rounded-lg border border-surface-border min-h-[44px]">
            <div class="w-2 h-2 rounded-full bg-success-green"></div>
            <span class="font-code-sm text-code-sm text-text-secondary">{{ auth()->user()->nama_lengkap }}</span>
        </div>
        <div class="w-8 h-8 rounded-full bg-tertiary-container flex items-center justify-center text-on-tertiary ml-2 shrink-0 cursor-pointer border border-surface-border"
            title="{{ Auth::user()->nama_lengkap ?? 'Guest' }}">
            <span
                class="font-label-caps text-label-caps">{{ strtoupper(substr(Auth::user()->nama_lengkap ?? 'G', 0, 2)) }}</span>
        </div>
    </div>
</header>