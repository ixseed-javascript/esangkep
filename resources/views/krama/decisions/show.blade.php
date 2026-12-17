<x-layouts.app :title="$decision->title" breadcrumb="Keputusan Bersama / Detail">
    <div class="flex items-center justify-between">
        <x-ui.badge :status="$decision->overall_status" />
        <x-ui.button href="{{ route('krama.decisions.index') }}" variant="secondary" size="sm" icon="arrow-left">Kembali</x-ui.button>
    </div>

    <div class="space-y-6">
        <x-ui.card title="Ringkasan Keputusan Bersama">
            <div class="grid sm:grid-cols-3 gap-4 pb-4 border-b border-line text-sm">
                <div>
                    <div class="text-xs text-muted">Sangkep Asal</div>
                    <a href="{{ route('krama.meetings.show', $decision->meeting) }}" class="font-medium text-primary hover:underline mt-0.5 block">{{ $decision->meeting?->title }}</a>
                </div>
                <div>
                    <div class="text-xs text-muted">Penanggung Jawab</div>
                    <div class="font-medium text-ink mt-0.5">{{ $decision->responsiblePerson?->name ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-muted">Progres Keseluruhan</div>
                    <div class="mt-1.5">
                        <x-ui.progress-bar :value="$decision->average_progress" />
                    </div>
                </div>
            </div>
            <div class="pt-4 text-sm text-ink leading-relaxed whitespace-pre-line">{{ $decision->description }}</div>
        </x-ui.card>

        <x-ui.card title="Rencana Tindak Lanjut ({{ $decision->actionItems->count() }})" :padding="false">
            @if($decision->actionItems->isEmpty())
                <x-ui.empty-state title="Belum ada item tindak lanjut" description="Pengurus belum menambahkan rincian langkah tindak lanjut." />
            @else
                <div class="divide-y divide-line">
                    @foreach($decision->actionItems as $item)
                        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('krama.follow-ups.show', $item) }}" class="font-semibold text-sm text-ink hover:text-primary">{{ $item->title }}</a>
                                    <x-ui.badge :status="$item->status" />
                                    @if($item->is_overdue)
                                        <x-ui.badge status="overdue" />
                                    @endif
                                </div>
                                <div class="text-xs text-muted">
                                    Pelaksana: <strong class="text-ink">{{ $item->assignee?->name ?? '-' }}</strong>
                                    &bull; Batas: {{ $item->due_date?->translatedFormat('d M Y') ?? '-' }}
                                </div>
                                <div class="pt-1.5 max-w-sm">
                                    <x-ui.progress-bar :value="$item->progress_percentage" />
                                </div>
                            </div>
                            <x-ui.button href="{{ route('krama.follow-ups.show', $item) }}" variant="secondary" size="sm">
                                {{ $item->assigned_to === auth()->id() ? 'Perbarui Progres' : 'Lihat Riwayat' }}
                            </x-ui.button>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    </div>
</x-layouts.app>
