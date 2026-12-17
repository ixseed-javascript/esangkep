<x-layouts.app :title="'Kelola Agenda: ' . $meeting->title" breadcrumb="Agenda Sangkep / Kelola Agenda">
    <div class="flex items-center justify-between">
        <p class="text-sm text-muted">Tambahkan, ubah, hapus, atau atur urutan agenda pembahasan Sangkep.</p>
        <x-ui.button href="{{ route('admin.meetings.show', $meeting) }}" variant="secondary" size="sm" icon="arrow-left">Kembali ke Detail Sangkep</x-ui.button>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-ui.card title="Daftar Agenda ({{ $meeting->agendas->count() }})">
                @if($meeting->agendas->isEmpty())
                    <x-ui.empty-state title="Belum ada item agenda" description="Gunakan formulir di samping untuk menambahkan item agenda pertama." />
                @else
                    <div class="space-y-3">
                        @foreach($meeting->agendas as $index => $agenda)
                            <div class="p-4 rounded-xl border border-line bg-ivory/40 space-y-3" x-data="{ editing: false }">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <span class="w-7 h-7 rounded-lg bg-forest text-white text-xs font-semibold flex items-center justify-center shrink-0">{{ $index + 1 }}</span>
                                        <div>
                                            <div class="font-semibold text-sm text-ink">{{ $agenda->title }}</div>
                                            @if($agenda->description)
                                                <p class="text-xs text-muted mt-1">{{ $agenda->description }}</p>
                                            @endif
                                            @if($agenda->aspiration)
                                                <div class="text-xs text-primary mt-1">Dari Aspirasi: {{ $agenda->aspiration->title }}</div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1 shrink-0">
                                        @if(!$loop->first)
                                            <form method="POST" action="{{ route('admin.meetings.agendas.reorder', [$meeting, $agenda]) }}">
                                                @csrf
                                                <input type="hidden" name="direction" value="up">
                                                <button type="submit" class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-line bg-white text-ink hover:bg-sage" title="Naik" aria-label="Naik">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                        @if(!$loop->last)
                                            <form method="POST" action="{{ route('admin.meetings.agendas.reorder', [$meeting, $agenda]) }}">
                                                @csrf
                                                <input type="hidden" name="direction" value="down">
                                                <button type="submit" class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-line bg-white text-ink hover:bg-sage" title="Turun" aria-label="Turun">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button" @click="editing = !editing" class="px-2.5 py-1 rounded-lg border border-line bg-white text-xs text-primary hover:bg-sage">Ubah</button>
                                        <form method="POST" action="{{ route('admin.meetings.agendas.destroy', [$meeting, $agenda]) }}" onsubmit="return confirm('Hapus item agenda ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg border border-red-200 bg-white text-xs text-red-600 hover:bg-red-50">Hapus</button>
                                        </form>
                                    </div>
                                </div>

                                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.meetings.agendas.update', [$meeting, $agenda]) }}" class="pt-3 border-t border-line space-y-3">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="sort_order" value="{{ $agenda->sort_order }}">
                                    <x-ui.input label="Judul Agenda" name="title" :value="$agenda->title" required />
                                    <x-ui.textarea label="Keterangan" name="description" :value="$agenda->description" rows="2" />
                                    <div class="flex gap-2">
                                        <x-ui.button type="submit" size="sm">Simpan</x-ui.button>
                                        <x-ui.button type="button" @click="editing = false" variant="secondary" size="sm">Batal</x-ui.button>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>

        <div>
            <x-ui.card title="Tambah Item Agenda">
                <form method="POST" action="{{ route('admin.meetings.agendas.store', $meeting) }}" class="space-y-4">
                    @csrf
                    <x-ui.input label="Judul Agenda" name="title" placeholder="Pokok bahasan..." required />
                    <x-ui.select label="Kaitkan Aspirasi (Opsional)" name="aspiration_id">
                        <option value="">-- Tidak ada --</option>
                        @foreach($availableAspirations as $asp)
                            <option value="{{ $asp->id }}">{{ $asp->title }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.textarea label="Keterangan" name="description" rows="3" />
                    <x-ui.button type="submit" class="w-full" icon="plus">Tambahkan ke Agenda</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
