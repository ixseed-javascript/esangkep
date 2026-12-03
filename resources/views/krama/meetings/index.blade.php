<x-layouts.app title="Agenda Sangkep" breadcrumb="Portal Krama / Agenda Sangkep">
    <p class="text-sm text-muted">Informasi jadwal musyawarah (Sangkep) Banjar beserta agenda dan notulensi yang dipublikasikan.</p>

    <x-ui.card :padding="false">
        <div class="p-4 border-b border-line">
            <form method="GET" class="grid sm:grid-cols-3 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul sangkep..." class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <select name="status" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Meeting::statusLabels() as $k => $v)
                        <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <x-ui.button type="submit" variant="secondary" class="flex-1">Filter</x-ui.button>
                    @if(request()->hasAny(['search', 'status']))
                        <x-ui.button href="{{ route('krama.meetings.index') }}" variant="ghost">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </div>

        @if($meetings->isEmpty())
            <x-ui.empty-state title="Belum ada jadwal sangkep" description="Jadwal sangkep yang dipublikasikan akan tampil di sini." />
        @else
            <div class="divide-y divide-line">
                @foreach($meetings as $meeting)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-ivory/50 transition">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('krama.meetings.show', $meeting) }}" class="text-base font-semibold text-ink hover:text-primary">{{ $meeting->title }}</a>
                                <x-ui.badge :status="$meeting->status" />
                            </div>
                            <div class="text-xs text-muted">
                                {{ $meeting->typeLabel() }} &bull; {{ $meeting->meeting_date->translatedFormat('d F Y') }}, {{ substr($meeting->start_time, 0, 5) }} WITA &bull; {{ $meeting->location }}
                            </div>
                            <div class="text-xs text-primary font-medium">{{ $meeting->agendas_count }} pokok agenda pembahasan</div>
                        </div>
                        <x-ui.button href="{{ route('krama.meetings.show', $meeting) }}" variant="secondary" size="sm">Lihat Detail</x-ui.button>
                    </div>
                @endforeach
            </div>
            <div class="p-4 border-t border-line">
                {{ $meetings->links() }}
            </div>
        @endif
    </x-ui.card>
</x-layouts.app>
