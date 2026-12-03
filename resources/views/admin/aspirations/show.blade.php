<x-layouts.app title="Detail & Tinjauan Aspirasi" breadcrumb="Aspirasi / Detail">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-ui.card>
                <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-line">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <x-ui.badge :status="$aspiration->status" />
                            <x-ui.badge :status="$aspiration->visibility" />
                            <span class="text-xs text-muted">{{ $aspiration->category?->name }}</span>
                        </div>
                        <h2 class="text-xl font-semibold text-ink">{{ $aspiration->title }}</h2>
                        <p class="text-xs text-muted mt-1">
                            Diajukan oleh <strong class="text-ink">{{ $aspiration->user?->name }}</strong> pada {{ $aspiration->created_at->translatedFormat('d F Y, H:i') }} WITA
                        </p>
                    </div>
                </div>

                <div class="py-5 text-sm text-ink leading-relaxed whitespace-pre-line">{{ $aspiration->description }}</div>

                @if($aspiration->attachment_path)
                    <div class="pt-4 border-t border-line flex items-center justify-between">
                        <span class="text-xs font-medium text-muted">Lampiran Pendukung</span>
                        <x-ui.button href="{{ route('attachments.aspiration', $aspiration) }}" target="_blank" variant="secondary" size="sm">
                            Lihat Lampiran
                        </x-ui.button>
                    </div>
                @endif
            </x-ui.card>

            @if($aspiration->admin_feedback)
                <x-ui.card title="Tanggapan Pengurus Sebelumnya">
                    <p class="text-sm text-ink leading-relaxed whitespace-pre-line">{{ $aspiration->admin_feedback }}</p>
                    @if($aspiration->reviewer)
                        <p class="text-xs text-muted mt-3">
                            Ditinjau oleh {{ $aspiration->reviewer->name }} &bull; {{ $aspiration->reviewed_at?->translatedFormat('d M Y, H:i') }} WITA
                        </p>
                    @endif
                </x-ui.card>
            @endif
        </div>

        <div>
            <x-ui.card title="Keputusan Tinjauan" subtitle="Ubah status dan berikan tanggapan resmi pengurus.">
                @php $transitions = $aspiration->allowedTransitions(); @endphp
                <form method="POST" action="{{ route('admin.aspirations.review', $aspiration) }}" class="space-y-4">
                    @csrf

                    <x-ui.select label="Status Aspirasi" name="status" required>
                        <option value="{{ $aspiration->status }}" selected>{{ $aspiration->statusLabel() }} (Saat ini)</option>
                        @foreach($transitions as $nextStatus)
                            <option value="{{ $nextStatus }}">{{ \App\Models\Aspiration::statusLabels()[$nextStatus] ?? $nextStatus }}</option>
                        @endforeach
                    </x-ui.select>

                    <x-ui.select label="Hubungkan ke Agenda Sangkep (Opsional)" name="meeting_id">
                        <option value="">-- Tidak dihubungkan --</option>
                        @foreach($meetings as $meeting)
                            <option value="{{ $meeting->id }}" @selected(old('meeting_id', $aspiration->meeting_id) == $meeting->id)>
                                {{ $meeting->meeting_date->format('d/m/Y') }} - {{ $meeting->title }}
                            </option>
                        @endforeach
                    </x-ui.select>

                    <label class="inline-flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input type="checkbox" name="add_to_agenda" value="1" class="rounded border-line text-primary focus:ring-primary/30">
                        <span>Tambahkan otomatis ke daftar agenda Sangkep tersebut</span>
                    </label>

                    <x-ui.textarea label="Tanggapan Pengurus" name="admin_feedback" :value="$aspiration->admin_feedback" rows="4" placeholder="Tuliskan catatan verifikasi atau tanggapan untuk pengusul..." />

                    <div class="pt-2 flex flex-col gap-2">
                        <x-ui.button type="submit" class="w-full">Simpan Tinjauan</x-ui.button>
                        <x-ui.button href="{{ route('admin.aspirations.index') }}" variant="secondary" class="w-full">Kembali ke Daftar</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
