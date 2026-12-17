<x-layouts.app :title="$actionItem->title" breadcrumb="Tindak Lanjut / Detail">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <x-ui.badge :status="$actionItem->status" />
            @if($actionItem->is_overdue)
                <x-ui.badge status="overdue" />
            @endif
        </div>
        <x-ui.button href="{{ route('krama.follow-ups.index') }}" variant="secondary" size="sm" icon="arrow-left">Kembali</x-ui.button>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="{{ $canUpdateProgress ? 'lg:col-span-2' : 'lg:col-span-3' }} space-y-6">
            <x-ui.card title="Informasi Pelaksanaan">
                <div class="grid sm:grid-cols-3 gap-4 pb-4 border-b border-line text-sm">
                    <div>
                        <div class="text-xs text-muted">Keputusan Terkait</div>
                        <a href="{{ route('krama.decisions.show', $actionItem->decision) }}" class="font-medium text-primary hover:underline mt-0.5 block">{{ $actionItem->decision?->title }}</a>
                    </div>
                    <div>
                        <div class="text-xs text-muted">Penanggung Jawab</div>
                        <div class="font-medium text-ink mt-0.5">{{ $actionItem->assignee?->name ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-muted">Batas Waktu</div>
                        <div class="font-medium mt-0.5 {{ $actionItem->is_overdue ? 'text-red-600' : 'text-ink' }}">{{ $actionItem->due_date?->translatedFormat('d M Y') ?? '-' }}</div>
                    </div>
                </div>
                <div class="pt-4 space-y-3">
                    <p class="text-sm text-ink">{{ $actionItem->description ?: 'Tidak ada keterangan tambahan.' }}</p>
                    <div>
                        <div class="text-xs text-muted mb-1.5">Progres Terkini</div>
                        <x-ui.progress-bar :value="$actionItem->progress_percentage" />
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="Riwayat Pembaruan Progres">
                @if($actionItem->progressUpdates->isEmpty())
                    <x-ui.empty-state title="Belum ada pembaruan" description="Belum ada laporan perkembangan untuk tindak lanjut ini." />
                @else
                    <ol class="relative border-l border-line ml-3 space-y-6">
                        @foreach($actionItem->progressUpdates as $update)
                            <li class="ml-6">
                                <span class="absolute -left-2.5 flex items-center justify-center w-5 h-5 rounded-full bg-sage border border-primary text-[10px] font-bold text-forest">&bull;</span>
                                <div class="p-4 rounded-xl border border-line bg-ivory/40">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-forest">Progres: {{ $update->progress_percentage }}%</span>
                                        <span class="text-xs text-muted">{{ $update->update_date?->translatedFormat('d M Y') ?? $update->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <p class="text-sm text-ink mt-2 whitespace-pre-line">{{ $update->description }}</p>
                                    <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                                        <span>Dilaporkan oleh: <strong class="text-ink">{{ $update->user?->name }}</strong></span>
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

        @if($canUpdateProgress)
            <div>
                <x-ui.card title="Laporkan Progres Baru" subtitle="Anda ditugaskan sebagai pelaksana tindak lanjut ini.">
                    <form method="POST" action="{{ route('krama.follow-ups.progress.store', $actionItem) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <x-ui.input label="Persentase Progres (%)" name="progress_percentage" type="number" min="0" max="100" :value="$actionItem->progress_percentage" required />
                        <x-ui.input label="Tanggal Laporan" name="update_date" type="date" value="{{ date('Y-m-d') }}" required />
                        <x-ui.textarea label="Catatan Perkembangan" name="description" rows="4" placeholder="Jelaskan perkembangan pekerjaan..." required />
                        <div>
                            <label class="block text-xs font-medium text-ink mb-1.5">Foto / Dokumen Bukti (Opsional)</label>
                            <input type="file" name="attachment" class="block w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-medium file:bg-sage file:text-forest hover:file:bg-sage/80">
                        </div>
                        <x-ui.button type="submit" class="w-full">Kirim Laporan Progres</x-ui.button>
                    </form>
                </x-ui.card>
            </div>
        @endif
    </div>
</x-layouts.app>
