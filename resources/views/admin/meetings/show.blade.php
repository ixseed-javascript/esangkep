<x-layouts.app :title="$meeting->title" breadcrumb="Agenda Sangkep / Detail">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <x-ui.badge :status="$meeting->status" />
            <x-ui.badge :status="$meeting->visibility" />
            <span class="text-xs text-muted">{{ $meeting->typeLabel() }}</span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-ui.button href="{{ route('admin.meetings.agendas', $meeting) }}" variant="secondary" size="sm">Kelola Agenda</x-ui.button>
            <x-ui.button href="{{ route('admin.decisions.create', ['meeting_id' => $meeting->id]) }}" variant="primary" size="sm" icon="plus">Catat Keputusan</x-ui.button>
            <x-ui.button href="{{ route('admin.meetings.edit', $meeting) }}" variant="secondary" size="sm">Ubah Jadwal</x-ui.button>
            <form method="POST" action="{{ route('admin.meetings.destroy', $meeting) }}" onsubmit="return confirm('Hapus jadwal Sangkep ini?');">
                @csrf
                @method('DELETE')
                <x-ui.button type="submit" variant="danger" size="sm">Hapus</x-ui.button>
            </form>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            {{-- Info Sangkep --}}
            <x-ui.card title="Informasi Musyawarah">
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

            {{-- Agenda Pembahasan --}}
            <x-ui.card title="Susunan Agenda ({{ $meeting->agendas->count() }})">
                <x-slot:headerActions>
                    <a href="{{ route('admin.meetings.agendas', $meeting) }}" class="text-xs font-medium text-primary hover:underline">Kelola Agenda</a>
                </x-slot:headerActions>
                @if($meeting->agendas->isEmpty())
                    <x-ui.empty-state title="Belum ada agenda" description="Tambahkan pokok bahasan atau aspirasi yang akan dimusyawarahkan." />
                @else
                    <ol class="space-y-3">
                        @foreach($meeting->agendas as $idx => $agenda)
                            <li class="p-3.5 rounded-xl border border-line bg-ivory/40">
                                <div class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-lg bg-forest text-white text-xs font-semibold flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-medium text-sm text-ink">{{ $agenda->title }}</div>
                                        @if($agenda->description)
                                            <p class="text-xs text-muted mt-1">{{ $agenda->description }}</p>
                                        @endif
                                        @if($agenda->aspiration)
                                            <div class="mt-1.5 text-xs text-primary">
                                                Terkait aspirasi: <a href="{{ route('admin.aspirations.show', $agenda->aspiration) }}" class="underline">{{ $agenda->aspiration->title }}</a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </x-ui.card>

            {{-- Notulensi & Dokumentasi --}}
            <x-ui.card title="Notulensi & Dokumentasi Sangkep" subtitle="Catat ringkasan pembahasan, poin penting, kesimpulan, dan lampiran hasil sangkep.">
                <form method="POST" action="{{ route('admin.meetings.minutes', $meeting) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <x-ui.textarea label="Ringkasan Pembahasan" name="minutes_summary" :value="$meeting->minutes_summary" rows="3" placeholder="Ringkasan jalannya sangkep dan kehadiran krama..." />
                    <x-ui.textarea label="Poin-Poin Penting Pembahasan" name="minutes_points" :value="$meeting->minutes_points" rows="4" placeholder="- Poin pembahasan pertama&#10;- Poin pembahasan kedua" />
                    <x-ui.textarea label="Kesimpulan Rapat" name="minutes_conclusions" :value="$meeting->minutes_conclusions" rows="3" placeholder="Kesimpulan akhir musyawarah mufakat..." />

                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Unggah Dokumentasi (PDF / Foto, maks. 5 MB)</label>
                        <input type="file" name="documentation" class="block w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-medium file:bg-sage file:text-forest hover:file:bg-sage/80">
                        @if($meeting->documentation_path)
                            <div class="mt-2">
                                <a href="{{ route('attachments.meeting', $meeting) }}" target="_blank" class="text-xs font-medium text-primary hover:underline">Lihat dokumentasi tersimpan &rarr;</a>
                            </div>
                        @endif
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input type="checkbox" name="mark_completed" value="1" @checked($meeting->status === \App\Models\Meeting::STATUS_COMPLETED) class="rounded border-line text-primary focus:ring-primary/30">
                        <span>Tandai Sangkep telah selesai</span>
                    </label>

                    <div class="pt-2">
                        <x-ui.button type="submit">Simpan Notulensi</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <div class="space-y-6">
            {{-- Keputusan Hasil Sangkep --}}
            <x-ui.card title="Keputusan Bersama ({{ $meeting->decisions->count() }})">
                @if($meeting->decisions->isEmpty())
                    <p class="text-xs text-muted">Belum ada keputusan yang dicatat untuk sangkep ini.</p>
                @else
                    <div class="space-y-3">
                        @foreach($meeting->decisions as $decision)
                            <a href="{{ route('admin.decisions.show', $decision) }}" class="block p-3.5 rounded-xl border border-line hover:border-primary/40 transition">
                                <div class="text-sm font-semibold text-ink">{{ $decision->title }}</div>
                                <div class="mt-2">
                                    <x-ui.progress-bar :value="$decision->average_progress" />
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>

            {{-- Aspirasi Terkait --}}
            <x-ui.card title="Aspirasi Terkait ({{ $meeting->aspirations->count() }})">
                @if($meeting->aspirations->isEmpty())
                    <p class="text-xs text-muted">Belum ada aspirasi yang dihubungkan ke sangkep ini.</p>
                @else
                    <ul class="space-y-2.5 text-xs">
                        @foreach($meeting->aspirations as $asp)
                            <li class="p-3 rounded-xl border border-line">
                                <a href="{{ route('admin.aspirations.show', $asp) }}" class="font-medium text-ink hover:text-primary">{{ $asp->title }}</a>
                                <div class="text-muted mt-1">Oleh: {{ $asp->user?->name }}</div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
