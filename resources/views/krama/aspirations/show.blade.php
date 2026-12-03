<x-layouts.app title="{{ $aspiration->title }}" breadcrumb="Aspirasi Saya / Detail">
    <div class="max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <x-ui.badge :status="$aspiration->status" />
                <x-ui.badge :status="$aspiration->visibility" />
            </div>
            <div class="flex items-center gap-2">
                @if($aspiration->isEditableByOwner())
                    <x-ui.button href="{{ route('krama.aspirations.edit', $aspiration) }}" variant="secondary" size="sm">Ubah</x-ui.button>
                    <form method="POST" action="{{ route('krama.aspirations.destroy', $aspiration) }}" onsubmit="return confirm('Batalkan dan hapus aspirasi ini?');">
                        @csrf
                        @method('DELETE')
                        <x-ui.button type="submit" variant="danger" size="sm">Hapus</x-ui.button>
                    </form>
                @endif
                <x-ui.button href="{{ route('krama.aspirations.index') }}" variant="secondary" size="sm">Kembali</x-ui.button>
            </div>
        </div>

        <x-ui.card>
            <div class="pb-4 border-b border-line">
                <div class="text-xs text-muted">{{ $aspiration->category?->name }} &bull; Diajukan {{ $aspiration->created_at->translatedFormat('d F Y, H:i') }} WITA</div>
                <h2 class="text-xl font-semibold text-ink mt-1">{{ $aspiration->title }}</h2>
            </div>

            <div class="py-5 text-sm text-ink leading-relaxed whitespace-pre-line">{{ $aspiration->description }}</div>

            @if($aspiration->attachment_path)
                <div class="pt-4 border-t border-line flex items-center justify-between">
                    <span class="text-xs text-muted">Lampiran Pendukung</span>
                    <x-ui.button href="{{ route('attachments.aspiration', $aspiration) }}" target="_blank" variant="secondary" size="sm">Lihat Lampiran</x-ui.button>
                </div>
            @endif
        </x-ui.card>

        @if($aspiration->admin_feedback || $aspiration->meeting)
            <x-ui.card title="Tanggapan & Tindak Lanjut Pengurus">
                @if($aspiration->admin_feedback)
                    <p class="text-sm text-ink leading-relaxed whitespace-pre-line">{{ $aspiration->admin_feedback }}</p>
                @endif
                @if($aspiration->meeting)
                    <div class="mt-4 p-3.5 rounded-xl bg-sage/50 border border-primary/20 text-xs">
                        <span class="text-muted">Dijadwalkan dalam musyawarah:</span>
                        <a href="{{ route('krama.meetings.show', $aspiration->meeting) }}" class="font-semibold text-forest hover:underline ml-1">{{ $aspiration->meeting->title }}</a>
                    </div>
                @endif
            </x-ui.card>
        @endif
    </div>
</x-layouts.app>
