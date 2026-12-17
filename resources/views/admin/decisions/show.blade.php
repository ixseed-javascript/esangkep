<x-layouts.app :title="$decision->title" breadcrumb="Keputusan Bersama / Detail">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <x-ui.badge :status="$decision->visibility" />
            <x-ui.badge :status="$decision->overall_status" />
        </div>
        <div class="flex items-center gap-2">
            <x-ui.button href="{{ route('admin.decisions.edit', $decision) }}" variant="secondary" size="sm">Ubah Keputusan</x-ui.button>
            <form method="POST" action="{{ route('admin.decisions.destroy', $decision) }}" onsubmit="return confirm('Hapus keputusan ini beserta seluruh tindak lanjutnya?');">
                @csrf
                @method('DELETE')
                <x-ui.button type="submit" variant="danger" size="sm">Hapus</x-ui.button>
            </form>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-ui.card title="Detail Keputusan Bersama">
                <div class="grid sm:grid-cols-3 gap-4 pb-4 border-b border-line text-sm">
                    <div>
                        <div class="text-xs text-muted">Sangkep Asal</div>
                        <a href="{{ route('admin.meetings.show', $decision->meeting) }}" class="font-medium text-primary hover:underline mt-0.5 block">{{ $decision->meeting?->title }}</a>
                    </div>
                    <div>
                        <div class="text-xs text-muted">Tanggal &amp; Target</div>
                        <div class="font-medium text-ink mt-0.5">{{ $decision->decision_date->translatedFormat('d M Y') }}</div>
                        <div class="text-xs text-muted">Target: {{ $decision->target_date?->translatedFormat('d M Y') ?? '-' }}</div>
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

            <x-ui.card title="Daftar Tindak Lanjut ({{ $decision->actionItems->count() }})" :padding="false">
                @if($decision->actionItems->isEmpty())
                    <x-ui.empty-state title="Belum ada tindak lanjut" description="Tambahkan item tindak lanjut melalui formulir di samping." />
                @else
                    <div class="divide-y divide-line">
                        @foreach($decision->actionItems as $item)
                            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('admin.follow-ups.show', $item) }}" class="font-semibold text-sm text-ink hover:text-primary">{{ $item->title }}</a>
                                        <x-ui.badge :status="$item->status" />
                                        @if($item->is_overdue)
                                            <x-ui.badge status="overdue" />
                                        @endif
                                    </div>
                                    <div class="text-xs text-muted">
                                        Pelaksana: <strong class="text-ink">{{ $item->assignee?->name ?? 'Belum ditentukan' }}</strong>
                                        &bull; Batas: {{ $item->due_date?->translatedFormat('d M Y') ?? '-' }}
                                    </div>
                                    <div class="pt-1.5 max-w-sm">
                                        <x-ui.progress-bar :value="$item->progress_percentage" />
                                    </div>
                                </div>
                                <x-ui.button href="{{ route('admin.follow-ups.show', $item) }}" variant="secondary" size="sm">Kelola Progres</x-ui.button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>

        <div>
            <x-ui.card title="Tambah Item Tindak Lanjut" subtitle="Tambahkan tugas pelaksanaan baru untuk keputusan ini.">
                <form method="POST" action="{{ route('admin.follow-ups.items.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="decision_id" value="{{ $decision->id }}">
                    <x-ui.input label="Judul Tindak Lanjut" name="title" required />
                    <x-ui.textarea label="Keterangan" name="description" rows="3" />
                    <x-ui.select label="Pelaksana / Penanggung Jawab" name="assigned_to">
                        <option value="">-- Pilih Pelaksana --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </x-ui.select>
                    <div class="grid grid-cols-2 gap-3">
                        <x-ui.input label="Tanggal Mulai" name="start_date" type="date" value="{{ date('Y-m-d') }}" />
                        <x-ui.input label="Batas Waktu" name="due_date" type="date" />
                    </div>
                    <x-ui.button type="submit" class="w-full" icon="plus">Tambah Tindak Lanjut</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
