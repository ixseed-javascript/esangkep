<x-layouts.app :title="$meeting->title" breadcrumb="Agenda Sangkep / Detail">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <x-ui.badge :status="$meeting->status" />
            <span class="text-xs text-muted">{{ $meeting->typeLabel() }}</span>
        </div>
        <x-ui.button href="{{ route('krama.meetings.index') }}" variant="secondary" size="sm" icon="arrow-left">Kembali</x-ui.button>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-ui.card title="Informasi Jadwal">
                <div class="grid sm:grid-cols-3 gap-4 pb-4 border-b border-line text-sm">
                    <div>
                        <div class="text-xs text-muted">Tanggal</div>
                        <div class="font-medium text-ink mt-0.5">{{ $meeting->meeting_date->translatedFormat('d F Y') }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-muted">Waktu</div>
                        <div class="font-medium text-ink mt-0.5">{{ substr($meeting->start_time, 0, 5) }} WITA</div>
                    </div>
                    <div>
                        <div class="text-xs text-muted">Lokasi</div>
                        <div class="font-medium text-ink mt-0.5">{{ $meeting->location }}</div>
                    </div>
                </div>
                <div class="pt-4 text-sm text-ink leading-relaxed">
                    {{ $meeting->description ?: 'Tidak ada deskripsi tambahan.' }}
                </div>
            </x-ui.card>

            <x-ui.card title="Agenda Pembahasan">
                @if($meeting->agendas->isEmpty())
                    <p class="text-xs text-muted">Agenda pembahasan belum dipublikasikan.</p>
                @else
                    <ol class="space-y-3">
                        @foreach($meeting->agendas as $idx => $agenda)
                            <li class="p-3.5 rounded-xl border border-line bg-ivory/40 flex items-start gap-3">
                                <span class="w-6 h-6 rounded-lg bg-forest text-white text-xs font-semibold flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                                <div>
                                    <div class="text-sm font-medium text-ink">{{ $agenda->title }}</div>
                                    @if($agenda->description)
                                        <p class="text-xs text-muted mt-1">{{ $agenda->description }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </x-ui.card>

            @if($meeting->minutes_summary || $meeting->minutes_points || $meeting->minutes_conclusions)
                <x-ui.card title="Notulensi Hasil Sangkep">
                    <div class="space-y-4 text-sm text-ink">
                        @if($meeting->minutes_summary)
                            <div>
                                <div class="text-xs font-semibold text-muted uppercase tracking-wider mb-1">Ringkasan Pembahasan</div>
                                <p class="leading-relaxed whitespace-pre-line">{{ $meeting->minutes_summary }}</p>
                            </div>
                        @endif
                        @if($meeting->minutes_points)
                            <div>
                                <div class="text-xs font-semibold text-muted uppercase tracking-wider mb-1">Poin Penting</div>
                                <p class="leading-relaxed whitespace-pre-line">{{ $meeting->minutes_points }}</p>
                            </div>
                        @endif
                        @if($meeting->minutes_conclusions)
                            <div>
                                <div class="text-xs font-semibold text-muted uppercase tracking-wider mb-1">Kesimpulan</div>
                                <p class="leading-relaxed whitespace-pre-line">{{ $meeting->minutes_conclusions }}</p>
                            </div>
                        @endif
                        @if($meeting->documentation_path)
                            <div class="pt-2">
                                <x-ui.button href="{{ route('attachments.meeting', $meeting) }}" target="_blank" variant="secondary" size="sm">Unduh Dokumentasi Sangkep</x-ui.button>
                            </div>
                        @endif
                    </div>
                </x-ui.card>
            @endif
        </div>

        <div>
            <x-ui.card title="Keputusan Dihasilkan ({{ $meeting->decisions->count() }})">
                @if($meeting->decisions->isEmpty())
                    <p class="text-xs text-muted">Belum ada keputusan yang dipublikasikan dari sangkep ini.</p>
                @else
                    <div class="space-y-3">
                        @foreach($meeting->decisions as $decision)
                            <a href="{{ route('krama.decisions.show', $decision) }}" class="block p-3.5 rounded-xl border border-line hover:border-primary/40 transition">
                                <div class="text-sm font-semibold text-ink">{{ $decision->title }}</div>
                                <div class="mt-2">
                                    <x-ui.progress-bar :value="$decision->average_progress" />
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
