<x-layouts.app title="Beranda Krama" breadcrumb="Portal Krama / Beranda">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm text-muted">Selamat datang, <strong class="text-ink">{{ auth()->user()->name }}</strong>. Pantau agenda sangkep, keputusan bersama, dan tindak lanjut Banjar.</p>
        </div>
        <x-ui.button href="{{ route('krama.aspirations.create') }}" icon="plus">Ajukan Aspirasi</x-ui.button>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-line p-5">
            <div class="text-xs font-medium text-muted">Aspirasi Saya</div>
            <div class="text-2xl font-bold text-ink mt-1">{{ $myAspirationsCount }}</div>
            <a href="{{ route('krama.aspirations.index') }}" class="text-xs text-primary hover:underline mt-1 inline-block">Lihat riwayat &rarr;</a>
        </div>
        <div class="bg-white rounded-2xl border border-line p-5">
            <div class="text-xs font-medium text-muted">Aspirasi Menunggu</div>
            <div class="text-2xl font-bold text-terracotta mt-1">{{ $myPendingCount }}</div>
            <div class="text-xs text-muted mt-1">Sedang ditinjau pengurus</div>
        </div>
        <div class="bg-white rounded-2xl border border-line p-5">
            <div class="text-xs font-medium text-muted">Sangkep Akan Datang</div>
            <div class="text-2xl font-bold text-ink mt-1">{{ $upcomingMeetings->count() }}</div>
            <a href="{{ route('krama.meetings.index') }}" class="text-xs text-primary hover:underline mt-1 inline-block">Lihat jadwal &rarr;</a>
        </div>
        <div class="bg-white rounded-2xl border border-line p-5">
            <div class="text-xs font-medium text-muted">Tugas Tindak Lanjut Saya</div>
            <div class="text-2xl font-bold text-primary mt-1">{{ $myAssignedItems->count() }}</div>
            <a href="{{ route('krama.follow-ups.index', ['mine' => 1]) }}" class="text-xs text-primary hover:underline mt-1 inline-block">Perbarui progres &rarr;</a>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        {{-- My Aspirations --}}
        <x-ui.card title="Aspirasi Terbaru Saya">
            <x-slot:headerActions>
                <a href="{{ route('krama.aspirations.index') }}" class="text-xs font-medium text-primary hover:underline">Semua</a>
            </x-slot:headerActions>

            @if($myAspirations->isEmpty())
                <x-ui.empty-state title="Belum ada aspirasi" description="Sampaikan usulan atau masukan Anda untuk kemajuan Banjar.">
                    <x-ui.button href="{{ route('krama.aspirations.create') }}" size="sm" icon="plus">Ajukan Aspirasi</x-ui.button>
                </x-ui.empty-state>
            @else
                <div class="space-y-3">
                    @foreach($myAspirations as $asp)
                        <a href="{{ route('krama.aspirations.show', $asp) }}" class="block p-3.5 rounded-xl border border-line hover:border-primary/40 transition">
                            <div class="flex items-start justify-between gap-2">
                                <div class="text-sm font-semibold text-ink">{{ $asp->title }}</div>
                                <x-ui.badge :status="$asp->status" />
                            </div>
                            <div class="text-xs text-muted mt-1">{{ $asp->category?->name }} &bull; {{ $asp->created_at->translatedFormat('d M Y') }}</div>
                        </a>
                    @endforeach
                </div>
            @endif
        </x-ui.card>

        {{-- Upcoming Sangkep --}}
        <x-ui.card title="Agenda Sangkep Terdekat">
            <x-slot:headerActions>
                <a href="{{ route('krama.meetings.index') }}" class="text-xs font-medium text-primary hover:underline">Semua Jadwal</a>
            </x-slot:headerActions>

            @if($upcomingMeetings->isEmpty())
                <x-ui.empty-state title="Belum ada jadwal sangkep" description="Jadwal sangkep mendatang akan tampil di sini." />
            @else
                <div class="space-y-3">
                    @foreach($upcomingMeetings as $meeting)
                        <a href="{{ route('krama.meetings.show', $meeting) }}" class="block p-3.5 rounded-xl border border-line hover:border-primary/40 transition">
                            <div class="flex items-start justify-between gap-2">
                                <div class="text-sm font-semibold text-ink">{{ $meeting->title }}</div>
                                <x-ui.badge :status="$meeting->status" />
                            </div>
                            <div class="text-xs text-muted mt-1">
                                {{ $meeting->meeting_date->translatedFormat('d M Y') }} &bull; {{ substr($meeting->start_time, 0, 5) }} WITA &bull; {{ $meeting->location }}
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    </div>

    {{-- Latest Published Decisions --}}
    <x-ui.card title="Keputusan Bersama Terbaru & Tindak Lanjut" :padding="false">
        <x-slot:headerActions>
            <a href="{{ route('krama.decisions.index') }}" class="text-xs font-medium text-primary hover:underline">Lihat Semua Keputusan</a>
        </x-slot:headerActions>

        @if($latestDecisions->isEmpty())
            <x-ui.empty-state title="Belum ada keputusan dipublikasikan" description="Keputusan hasil sangkep akan muncul di sini setelah dipublikasikan." />
        @else
            <x-ui.table>
                <x-slot:head>
                    <th class="px-6 py-3">Keputusan</th>
                    <th class="px-4 py-3">Penanggung Jawab</th>
                    <th class="px-4 py-3">Target</th>
                    <th class="px-4 py-3 w-48">Progres Pelaksanaan</th>
                </x-slot:head>
                @foreach($latestDecisions as $decision)
                    <tr class="hover:bg-ivory/50 transition">
                        <td class="px-6 py-3.5">
                            <a href="{{ route('krama.decisions.show', $decision) }}" class="font-medium text-ink hover:text-primary">{{ $decision->title }}</a>
                            <div class="text-xs text-muted mt-0.5">{{ $decision->meeting?->title }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-ink">{{ $decision->responsiblePerson?->name ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-xs text-muted whitespace-nowrap">{{ $decision->target_date?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3.5"><x-ui.progress-bar :value="$decision->average_progress" /></td>
                    </tr>
                @endforeach
            </x-ui.table>
        @endif
    </x-ui.card>
</x-layouts.app>
