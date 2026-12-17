@php
    $exportParams = array_filter(['from' => $from, 'to' => $to]);
@endphp

<x-layouts.app title="Laporan & Statistik" breadcrumb="Pengurus Banjar / Laporan">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-muted">Rekapitulasi data aspirasi, pelaksanaan sangkep, keputusan, dan progres tindak lanjut.</p>
        <div class="flex flex-wrap gap-2">
            <x-ui.button href="{{ route('admin.reports.export', array_merge(['type' => 'aspirations'], $exportParams)) }}" variant="secondary" size="sm">Unduh CSV Aspirasi</x-ui.button>
            <x-ui.button href="{{ route('admin.reports.export', array_merge(['type' => 'meetings'], $exportParams)) }}" variant="secondary" size="sm">Unduh CSV Sangkep</x-ui.button>
            <x-ui.button href="{{ route('admin.reports.export', array_merge(['type' => 'followups'], $exportParams)) }}" variant="primary" size="sm">Unduh CSV Tindak Lanjut</x-ui.button>
        </div>
    </div>

    <x-ui.card>
        <form method="GET" class="grid sm:grid-cols-3 gap-4 items-end">
            <x-ui.input label="Dari Tanggal" name="from" type="date" :value="$from" />
            <x-ui.input label="Sampai Tanggal" name="to" type="date" :value="$to" />
            <div class="flex gap-2">
                <x-ui.button type="submit" class="flex-1">Terapkan Filter</x-ui.button>
                @if($from || $to)
                    <x-ui.button href="{{ route('admin.reports.index') }}" variant="secondary">Reset</x-ui.button>
                @endif
            </div>
        </form>
        @if($from || $to)
            <p class="text-xs text-primary mt-3">
                Filter aktif ({{ $from ?: 'awal' }} s.d. {{ $to ?: 'sekarang' }}): tombol Unduh CSV di atas akan mengekspor data sesuai rentang tanggal ini.
            </p>
        @endif
    </x-ui.card>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-line p-5">
            <div class="text-xs text-muted">Total Aspirasi</div>
            <div class="text-2xl font-bold text-ink mt-1">{{ $summary['aspirations_total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-line p-5">
            <div class="text-xs text-muted">Total Sangkep</div>
            <div class="text-2xl font-bold text-ink mt-1">{{ $summary['meetings_total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-line p-5">
            <div class="text-xs text-muted">Total Keputusan</div>
            <div class="text-2xl font-bold text-ink mt-1">{{ $summary['decisions_total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-line p-5">
            <div class="text-xs text-muted">Item Tindak Lanjut</div>
            <div class="text-2xl font-bold text-ink mt-1">{{ $summary['actions_total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-line p-5">
            <div class="text-xs text-muted">Rata-rata Progres</div>
            <div class="text-2xl font-bold text-primary mt-1">{{ $summary['avg_progress'] }}%</div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <x-ui.card title="Ringkasan Status Aspirasi">
            <div class="space-y-3">
                @foreach(\App\Models\Aspiration::statusLabels() as $key => $label)
                    @php
                        $count = $aspirationByStatus[$key] ?? 0;
                        $pct = $summary['aspirations_total'] > 0 ? round(($count / $summary['aspirations_total']) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-medium text-ink">{{ $label }}</span>
                            <span class="text-muted">{{ $count }} ({{ $pct }}%)</span>
                        </div>
                        <x-ui.progress-bar :value="$pct" :showLabel="false" />
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card title="Ringkasan Progres Tindak Lanjut">
            <div class="space-y-3">
                @foreach(\App\Models\ActionItem::statusLabels() as $key => $label)
                    @php
                        $count = $actionByStatus[$key] ?? 0;
                        $pct = $summary['actions_total'] > 0 ? round(($count / $summary['actions_total']) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-medium text-ink">{{ $label }}</span>
                            <span class="text-muted">{{ $count }} ({{ $pct }}%)</span>
                        </div>
                        <x-ui.progress-bar :value="$pct" :showLabel="false" />
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</x-layouts.app>
