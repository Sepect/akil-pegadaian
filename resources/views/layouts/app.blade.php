<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Pegadaian Warehouse')</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <!-- Tailwind CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-background text-text-primary antialiased flex h-screen overflow-hidden font-body-md" x-data="{ sidebarOpen: false }">

    <div x-cloak x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-on-surface/50 lg:hidden" @click="sidebarOpen = false"></div>

    @include('components.sidebar')

    <div class="flex-1 flex flex-col w-full h-full overflow-hidden relative">
        @include('components.topbar')
        <main class="flex-1 overflow-y-auto w-full bg-background p-margin-page">
            <div class="max-w-container-max mx-auto w-full pb-12">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
