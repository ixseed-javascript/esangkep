<x-layouts.app title="Dashboard" breadcrumb="Pengurus Banjar / Beranda">
    {{-- Quick Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm text-muted">Ringkasan aktivitas musyawarah, aspirasi krama, dan tindak lanjut keputusan Banjar.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <x-ui.button href="{{ route('admin.meetings.create') }}" variant="primary" size="sm" icon="plus">
                Buat Agenda Sangkep
            </x-ui.button>
            <x-ui.button href="{{ route('admin.aspirations.index') }}" variant="secondary" size="sm">
                Tinjau Aspirasi
            </x-ui.button>
            <x-ui.button href="{{ route('admin.decisions.create') }}" variant="secondary" size="sm">
                Catat Keputusan
            </x-ui.button>
            <x-ui.button href="{{ route('admin.reports.index') }}" variant="secondary" size="sm">
                Lihat Laporan
            </x-ui.button>
        </div>
    </div>

    {{-- 6 Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-line p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-medium text-muted">Total Krama Terdaftar</div>
                <div class="text-2xl font-bold text-ink mt-1">{{ $totalMembers }}</div>
                <div class="text-xs text-primary mt-1">Warga banjar aktif &amp; terdaftar</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sage text-forest flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-line p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-medium text-muted">Total Aspirasi Masuk</div>
                <div class="text-2xl font-bold text-ink mt-1">{{ $totalAspirations }}</div>
                <div class="text-xs text-muted mt-1">Keseluruhan usulan &amp; masukan</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sage text-forest flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-line p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-medium text-muted">Aspirasi Menunggu Tinjauan</div>
                <div class="text-2xl font-bold text-terracotta mt-1">{{ $pendingAspirations }}</div>
                <div class="text-xs text-muted mt-1">Perlu verifikasi pengurus</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-terracotta/15 text-terracotta flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-line p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-medium text-muted">Sangkep Akan Datang</div>
                <div class="text-2xl font-bold text-ink mt-1">{{ $upcomingMeetings }}</div>
                <div class="text-xs text-muted mt-1">Jadwal musyawarah aktif</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sage text-forest flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-line p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-medium text-muted">Total Keputusan Bersama</div>
                <div class="text-2xl font-bold text-ink mt-1">{{ $totalDecisions }}</div>
                <div class="text-xs text-muted mt-1">Terdokumentasi dari sangkep</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sage text-forest flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-line p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-medium text-muted">Keputusan Sedang Berjalan</div>
                <div class="text-2xl font-bold text-primary mt-1">{{ $decisionsInProgress }}</div>
                <div class="text-xs text-muted mt-1">Memiliki tindak lanjut aktif</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-gold/20 text-ink flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Recent Aspirations & Upcoming Meetings --}}
    <div class="grid lg:grid-cols-3 gap-6">
        <x-ui.card title="Aspirasi Terbaru" subtitle="Usulan dan masukan krama terkini" class="lg:col-span-2" :padding="false">
            <x-slot:headerActions>
                <a href="{{ route('admin.aspirations.index') }}" class="text-xs font-medium text-primary hover:underline">Lihat Semua</a>
            </x-slot:headerActions>

            @if($recentAspirations->isEmpty())
                <x-ui.empty-state title="Belum ada aspirasi" description="Aspirasi yang diajukan warga akan tampil di sini." />
            @else
                <x-ui.table>
                    <x-slot:head>
                        <th class="px-6 py-3">Judul Aspirasi</th>
                        <th class="px-4 py-3">Pengusul</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-6 py-3">Status</th>
                    </x-slot:head>
                    @foreach($recentAspirations as $asp)
                        <tr class="hover:bg-ivory/50 transition">
                            <td class="px-6 py-3.5 font-medium">
                                <a href="{{ route('admin.aspirations.show', $asp) }}" class="text-ink hover:text-primary">{{ $asp->title }}</a>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-muted">{{ $asp->user?->name }}</td>
                            <td class="px-4 py-3.5 text-xs text-muted">{{ $asp->category?->name }}</td>
                            <td class="px-4 py-3.5 text-xs text-muted whitespace-nowrap">{{ $asp->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-3.5"><x-ui.badge :status="$asp->status" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @endif
        </x-ui.card>

        <x-ui.card title="Agenda Sangkep Terdekat" subtitle="Jadwal musyawarah yang akan datang">
            <x-slot:headerActions>
                <a href="{{ route('admin.meetings.index') }}" class="text-xs font-medium text-primary hover:underline">Semua Jadwal</a>
            </x-slot:headerActions>

            @if($upcomingMeetingsList->isEmpty())
                <x-ui.empty-state title="Tidak ada jadwal" description="Belum ada agenda sangkep yang dijadwalkan." />
            @else
                <div class="space-y-3">
                    @foreach($upcomingMeetingsList as $meeting)
                        <a href="{{ route('admin.meetings.show', $meeting) }}" class="block p-3.5 rounded-xl border border-line hover:border-primary/40 hover:bg-ivory/60 transition">
                            <div class="flex items-start justify-between gap-2">
                                <div class="text-sm font-semibold text-ink line-clamp-1">{{ $meeting->title }}</div>
                                <x-ui.badge :status="$meeting->status" />
                            </div>
                            <div class="mt-2 text-xs text-muted space-y-1">
                                <div>{{ $meeting->meeting_date->translatedFormat('d M Y') }} &bull; {{ substr($meeting->start_time, 0, 5) }} WITA</div>
                                <div class="truncate">{{ $meeting->location }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    </div>

    {{-- Decision Progress --}}
    <x-ui.card title="Progres Keputusan Bersama" subtitle="Pemantauan pelaksanaan keputusan hasil sangkep" :padding="false">
        <x-slot:headerActions>
            <a href="{{ route('admin.follow-ups.index') }}" class="text-xs font-medium text-primary hover:underline">Kelola Tindak Lanjut</a>
        </x-slot:headerActions>

        @if($decisionProgressList->isEmpty())
            <x-ui.empty-state title="Belum ada keputusan" description="Keputusan hasil sangkep akan muncul di sini." />
        @else
            <x-ui.table>
                <x-slot:head>
                    <th class="px-6 py-3">Keputusan</th>
                    <th class="px-4 py-3">Penanggung Jawab</th>
                    <th class="px-4 py-3">Target Selesai</th>
                    <th class="px-4 py-3 w-48">Progres</th>
                    <th class="px-6 py-3">Status</th>
                </x-slot:head>
                @foreach($decisionProgressList as $decision)
                    <tr class="hover:bg-ivory/50 transition">
                        <td class="px-6 py-3.5 font-medium">
                            <a href="{{ route('admin.decisions.show', $decision) }}" class="text-ink hover:text-primary">{{ $decision->title }}</a>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-muted">{{ $decision->responsiblePerson?->name ?? 'Belum ditentukan' }}</td>
                        <td class="px-4 py-3.5 text-xs text-muted whitespace-nowrap">{{ $decision->target_date?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3.5"><x-ui.progress-bar :value="$decision->average_progress" /></td>
                        <td class="px-6 py-3.5"><x-ui.badge :status="$decision->overall_status" /></td>
                    </tr>
                @endforeach
            </x-ui.table>
        @endif
    </x-ui.card>
</x-layouts.app>
