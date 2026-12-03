@php
    $user = auth()->user();
    $isAdmin = $user && $user->isAdmin();

    $navItems = $isAdmin
        ? [
            ['label' => 'Beranda', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'home'],
            ['label' => 'Data Krama', 'route' => 'admin.members.index', 'active' => 'admin.members.*', 'icon' => 'users'],
            ['label' => 'Aspirasi', 'route' => 'admin.aspirations.index', 'active' => 'admin.aspirations.*', 'icon' => 'message'],
            ['label' => 'Agenda Sangkep', 'route' => 'admin.meetings.index', 'active' => 'admin.meetings.*', 'icon' => 'calendar'],
            ['label' => 'Keputusan Bersama', 'route' => 'admin.decisions.index', 'active' => 'admin.decisions.*', 'icon' => 'document'],
            ['label' => 'Tindak Lanjut', 'route' => 'admin.follow-ups.index', 'active' => 'admin.follow-ups.*', 'icon' => 'check-circle'],
            ['label' => 'Laporan', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'icon' => 'chart'],
            ['label' => 'Profil & Pengaturan', 'route' => 'profile.edit', 'active' => 'profile.*', 'icon' => 'settings'],
        ]
        : [
            ['label' => 'Beranda', 'route' => 'krama.dashboard', 'active' => 'krama.dashboard', 'icon' => 'home'],
            ['label' => 'Aspirasi Saya', 'route' => 'krama.aspirations.index', 'active' => 'krama.aspirations.*', 'icon' => 'message'],
            ['label' => 'Agenda Sangkep', 'route' => 'krama.meetings.index', 'active' => 'krama.meetings.*', 'icon' => 'calendar'],
            ['label' => 'Keputusan Bersama', 'route' => 'krama.decisions.index', 'active' => 'krama.decisions.*', 'icon' => 'document'],
            ['label' => 'Tindak Lanjut', 'route' => 'krama.follow-ups.index', 'active' => 'krama.follow-ups.*', 'icon' => 'check-circle'],
            ['label' => 'Profil Saya', 'route' => 'profile.edit', 'active' => 'profile.*', 'icon' => 'settings'],
        ];
@endphp

<div class="flex flex-col h-full bg-forest text-white">
    {{-- Brand Header --}}
    <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('krama.dashboard') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/10 border border-gold/40 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l8-4.5M12 12v9M12 12L4 7.5" />
                </svg>
            </div>
            <div>
                <div class="text-base font-bold tracking-tight text-white">E-Sangkep</div>
                <div class="text-[11px] text-white/65">Banjar Digital &bull; Pawongan</div>
            </div>
        </a>
        <button type="button" @click="mobileMenuOpen = false" class="lg:hidden text-white/70 hover:text-white p-1">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Role Pill --}}
    <div class="px-6 pt-4 pb-2">
        <div class="px-3 py-2 rounded-xl bg-white/8 border border-white/10 flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-gold shrink-0"></span>
            <span class="text-xs font-medium text-white/90 truncate">{{ $user?->roleLabel() }}</span>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-3 py-3 space-y-1 overflow-y-auto">
        @foreach($navItems as $item)
            @php $isActive = request()->routeIs($item['active']); @endphp
            <a
                href="{{ route($item['route']) }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 {{ $isActive ? 'bg-primary text-white shadow-xs' : 'text-white/75 hover:bg-white/8 hover:text-white' }}"
            >
                @switch($item['icon'])
                    @case('home')
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        @break
                    @case('users')
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        @break
                    @case('message')
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        @break
                    @case('calendar')
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        @break
                    @case('document')
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        @break
                    @case('check-circle')
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        @break
                    @case('chart')
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        @break
                    @case('settings')
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        @break
                @endswitch
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Cultural Note Footer --}}
    <div class="p-4 m-3 rounded-xl bg-white/6 border border-white/10">
        <p class="text-[11px] leading-relaxed text-white/70">
            <span class="text-gold font-semibold">Tri Hita Karana</span> &mdash; Mendukung transparansi dan harmoni musyawarah Banjar tanpa menggantikan mekanisme adat.
        </p>
    </div>
</div>
