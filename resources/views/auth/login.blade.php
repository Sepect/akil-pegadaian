@extends('layouts.auth')

@section('title', 'Login - Pegadaian Warehouse')

@section('content')
<div class="w-full max-w-md bg-surface border border-surface-border rounded-xl shadow-sm p-8 flex flex-col gap-6">
    <div class="flex flex-col items-center text-center gap-2">
        <div class="w-16 h-16 bg-primary-container rounded-full flex items-center justify-center mb-2">
            <svg class="w-8 h-8 text-on-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4" /></svg>
        </div>
        <h1 class="font-headline-lg text-2xl font-bold text-primary">Pegadaian Warehouse</h1>
        <p class="text-text-secondary font-body-md">Sistem Monitoring Jaminan Kendaraan</p>
    </div>
    
    <form class="flex flex-col gap-4" action="{{ route('login') }}" method="POST">
        @csrf
        
        @if($errors->any())
            <div class="bg-error-red/10 border border-error-red/20 text-error-red p-3 rounded-lg text-sm font-medium">
                Kredensial tidak valid. Silakan coba lagi.
            </div>
        @endif

        <div class="flex flex-col gap-1">
            <label class="font-body-md font-medium" for="email">Email Address</label>
            <input type="email" name="email" id="email" class="w-full h-[44px] px-3 border border-surface-border rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="admin@pegadaian.co.id" value="{{ old('email') }}" required>
        </div>
        <div class="flex flex-col gap-1">
            <label class="font-body-md font-medium" for="password">Password</label>
            <input type="password" name="password" id="password" class="w-full h-[44px] px-3 border border-surface-border rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="••••••••" required>
        </div>
        <button type="submit" class="w-full h-[44px] bg-primary-container text-on-primary font-bold rounded-lg hover:bg-primary transition-colors mt-2 active:scale-95">
            Log In
        </button>
    </form>
</div>
@endsection
