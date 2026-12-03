@props([
    'title' => 'Beranda',
    'breadcrumb' => null,
])

@php
    $user = auth()->user();
    $unreadNotifications = $user ? $user->appNotifications()->unread()->latest()->take(5)->get() : collect();
    $unreadCount = $user ? $user->appNotifications()->unread()->count() : 0;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — E-Sangkep</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ivory text-ink antialiased" x-data="{ mobileMenuOpen: false }">
    <div class="flex min-h-screen">
        {{-- Desktop Sidebar --}}
        <aside class="hidden lg:block w-64 shrink-0 sticky top-0 h-screen">
            <x-layouts.sidebar />
        </aside>

        {{-- Mobile Drawer Sidebar --}}
        <div
            x-show="mobileMenuOpen"
            x-cloak
            class="fixed inset-0 z-50 lg:hidden flex"
        >
            <div x-show="mobileMenuOpen" x-transition.opacity @click="mobileMenuOpen = false" class="fixed inset-0 bg-ink/40"></div>
            <aside x-show="mobileMenuOpen" x-transition class="relative w-72 max-w-full h-full z-10 shadow-2xl">
                <x-layouts.sidebar />
            </aside>
        </div>

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top Navbar --}}
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-xs border-b border-line px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="mobileMenuOpen = true"
                        class="lg:hidden p-2 rounded-xl text-ink hover:bg-sage/60 transition"
                        aria-label="Buka menu"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        @if($breadcrumb)
                            <div class="text-[11px] text-muted truncate">{{ $breadcrumb }}</div>
                        @endif
                        <h1 class="text-base sm:text-lg font-semibold text-ink truncate">{{ $title }}</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    {{-- Notifications Dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button
                            type="button"
                            @click="open = !open"
                            class="relative p-2 rounded-xl text-muted hover:text-ink hover:bg-sage/50 transition"
                            aria-label="Notifikasi"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if($unreadCount > 0)
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-terracotta"></span>
                            @endif
                        </button>

                        <div
                            x-show="open"
                            x-cloak
                            @click.outside="open = false"
                            class="absolute right-0 mt-2 w-80 bg-white rounded-2xl border border-line shadow-lg overflow-hidden z-40"
                        >
                            <div class="px-4 py-3 border-b border-line flex items-center justify-between">
                                <span class="text-xs font-semibold text-ink">Notifikasi ({{ $unreadCount }})</span>
                                @if($unreadCount > 0)
                                    <form method="POST" action="{{ route('notifications.read-all') }}">
                                        @csrf
                                        <button type="submit" class="text-xs text-primary hover:underline">Tandai semua dibaca</button>
                                    </form>
                                @endif
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-line">
                                @forelse($unreadNotifications as $notif)
                                    <a href="{{ $notif->url ?? '#' }}" class="block px-4 py-3 hover:bg-ivory/70 transition">
                                        <div class="text-xs font-semibold text-ink">{{ $notif->title }}</div>
                                        <div class="text-xs text-muted mt-0.5 line-clamp-2">{{ $notif->message }}</div>
                                        <div class="text-[11px] text-muted/80 mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-muted">
                                        Tidak ada notifikasi baru.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- User Menu --}}
                    <div class="relative" x-data="{ open: false }">
                        <button
                            type="button"
                            @click="open = !open"
                            class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl border border-line hover:bg-sage/40 transition"
                        >
                            <div class="w-7 h-7 rounded-lg bg-forest text-white text-xs font-semibold flex items-center justify-center">
                                {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <div class="text-xs font-semibold text-ink leading-tight max-w-[140px] truncate">{{ $user?->name }}</div>
                                <div class="text-[11px] text-muted leading-tight">{{ $user?->roleLabel() }}</div>
                            </div>
                            <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div
                            x-show="open"
                            x-cloak
                            @click.outside="open = false"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-2xl border border-line shadow-lg py-1.5 z-40"
                        >
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-xs font-medium text-ink hover:bg-sage/40">
                                Profil Saya
                            </a>
                            <div class="my-1 border-t border-line"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs font-medium text-red-600 hover:bg-red-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Body --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" class="rounded-xl border border-primary/25 bg-sage px-4 py-3 text-sm text-forest flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="show = false" class="text-forest/70 hover:text-forest text-xs font-medium">Tutup</button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 flex items-center justify-between gap-3">
                        <span>{{ session('error') }}</span>
                        <button type="button" @click="show = false" class="text-red-700/70 hover:text-red-700 text-xs font-medium">Tutup</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        <div class="font-semibold mb-1">Terdapat kesalahan pada isian formulir:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
