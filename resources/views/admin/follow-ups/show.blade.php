<x-layouts.app :title="$actionItem->title" breadcrumb="Tindak Lanjut / Detail">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <x-ui.badge :status="$actionItem->status" />
            @if($actionItem->is_overdue)
                <x-ui.badge status="overdue" />
            @endif
        </div>
        <x-ui.button href="{{ route('admin.follow-ups.index') }}" variant="secondary" size="sm" icon="arrow-left">Kembali ke Daftar</x-ui.button>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-ui.card title="Informasi Tindak Lanjut">
                <div class="grid sm:grid-cols-3 gap-4 pb-4 border-b border-line text-sm">
                    <div>
                        <div class="text-xs text-muted">Keputusan Terkait</div>
                        <a href="{{ route('admin.decisions.show', $actionItem->decision) }}" class="font-medium text-primary hover:underline mt-0.5 block">{{ $actionItem->decision?->title }}</a>
                    </div>
                    <div>
                        <div class="text-xs text-muted">Penanggung Jawab</div>
                        <div class="font-medium text-ink mt-0.5">{{ $actionItem->assignee?->name ?? 'Belum ditentukan' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-muted">Jadwal Pelaksanaan</div>
                        <div class="font-medium text-ink mt-0.5">
                            {{ $actionItem->start_date?->translatedFormat('d M Y') ?? '-' }} s/d {{ $actionItem->due_date?->translatedFormat('d M Y') ?? '-' }}
                        </div>
                    </div>
                </div>
                <div class="pt-4 space-y-3">
                    <div class="text-sm text-ink">{{ $actionItem->description ?: 'Tidak ada keterangan tambahan.' }}</div>
                    <div class="pt-2">
                        <div class="text-xs font-medium text-muted mb-1.5">Progres Saat Ini</div>
                        <x-ui.progress-bar :value="$actionItem->progress_percentage" />
                    </div>
                </div>
            </x-ui.card>

            {{-- Timeline Riwayat Progres --}}
            <x-ui.card title="Riwayat Pembaruan Progres" subtitle="Seluruh catatan pembaruan tersimpan secara historis dan tidak tertimpa.">
                @if($actionItem->progressUpdates->isEmpty())
                    <x-ui.empty-state title="Belum ada pembaruan" description="Catat perkembangan pelaksanaan melalui formulir di samping." />
                @else
                    <ol class="relative border-l border-line ml-3 space-y-6">
                        @foreach($actionItem->progressUpdates as $update)
                            <li class="ml-6">
                                <span class="absolute -left-2.5 flex items-center justify-center w-5 h-5 rounded-full bg-sage border border-primary text-[10px] font-bold text-forest">
                                    &bull;
                                </span>
                                <div class="p-4 rounded-xl border border-line bg-ivory/40">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-forest">Progres: {{ $update->progress_percentage }}%</span>
                                        <span class="text-xs text-muted">{{ $update->update_date?->translatedFormat('d M Y') ?? $update->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <p class="text-sm text-ink mt-2 whitespace-pre-line">{{ $update->description }}</p>
                                    <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                                        <span>Dicatat oleh: <strong class="text-ink">{{ $update->user?->name }}</strong></span>
                                        @if($update->attachment_path)
                                            <a href="{{ route('attachments.progress', $update) }}" target="_blank" class="text-primary font-medium hover:underline">Lihat Lampiran &rarr;</a>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="Catat Pembaruan Progres" subtitle="Tambahkan catatan perkembangan terbaru.">
                <form method="POST" action="{{ route('admin.follow-ups.progress.store', $actionItem) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <x-ui.input label="Persentase Progres (%)" name="progress_percentage" type="number" min="0" max="100" :value="$actionItem->progress_percentage" required />
                    <x-ui.input label="Tanggal Pembaruan" name="update_date" type="date" value="{{ date('Y-m-d') }}" required />
                    <x-ui.select label="Status" name="status">
                        <option value="">Otomatis berdasarkan persentase</option>
                        @foreach(\App\Models\ActionItem::statusLabels() as $k => $v)
                            <option value="{{ $k }}">{{ $v }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.textarea label="Deskripsi Perkembangan" name="description" rows="3" placeholder="Jelaskan progres yang telah dicapai..." required />
                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Lampiran Bukti (Opsional)</label>
                        <input type="file" name="attachment" class="block w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-medium file:bg-sage file:text-forest hover:file:bg-sage/80">
                    </div>
                    <x-ui.button type="submit" class="w-full">Simpan Pembaruan</x-ui.button>
                </form>
            </x-ui.card>

            <x-ui.card title="Pengaturan Penugasan">
                <form method="POST" action="{{ route('admin.follow-ups.update', $actionItem) }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <x-ui.input label="Judul Tugas" name="title" :value="$actionItem->title" required />
                    <x-ui.select label="Pelaksana" name="assigned_to">
                        <option value="">-- Belum ditentukan --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" @selected($actionItem->assigned_to == $u->id)>{{ $u->name }}</option>
                        @endforeach
                    </x-ui.select>
                    <div class="grid grid-cols-2 gap-3">
                        <x-ui.input label="Mulai" name="start_date" type="date" :value="$actionItem->start_date?->format('Y-m-d')" />
                        <x-ui.input label="Batas Waktu" name="due_date" type="date" :value="$actionItem->due_date?->format('Y-m-d')" />
                    </div>
                    <x-ui.select label="Status" name="status" required>
                        @foreach(\App\Models\ActionItem::statusLabels() as $k => $v)
                            <option value="{{ $k }}" @selected($actionItem->status === $k)>{{ $v }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.button type="submit" variant="secondary" class="w-full">Simpan Pengaturan</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
