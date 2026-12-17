<x-layouts.app title="Aspirasi Saya" breadcrumb="Portal Krama / Aspirasi Saya">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-muted">Pantau status pengajuan aspirasi dan tanggapan resmi dari Pengurus Banjar.</p>
        <x-ui.button href="{{ route('krama.aspirations.create') }}" icon="plus">Ajukan Aspirasi Baru</x-ui.button>
    </div>

    <x-ui.card :padding="false">
        <div class="p-4 border-b border-line">
            <form method="GET" class="grid sm:grid-cols-3 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul aspirasi..." class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <select name="status" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Aspiration::statusLabels() as $k => $v)
                        <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <x-ui.button type="submit" variant="secondary" class="flex-1">Filter</x-ui.button>
                    @if(request()->hasAny(['search', 'status']))
                        <x-ui.button href="{{ route('krama.aspirations.index') }}" variant="ghost">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </div>

        @if($aspirations->isEmpty())
            <x-ui.empty-state title="Belum ada aspirasi" description="Anda belum mengajukan aspirasi atau tidak ada yang cocok dengan filter.">
                <x-ui.button href="{{ route('krama.aspirations.create') }}" size="sm" icon="plus">Ajukan Aspirasi</x-ui.button>
            </x-ui.empty-state>
        @else
            <x-ui.table>
                <x-slot:head>
                    <th class="px-6 py-3">Judul Aspirasi</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </x-slot:head>
                @foreach($aspirations as $asp)
                    <tr class="hover:bg-ivory/50 transition">
                        <td class="px-6 py-3.5">
                            <a href="{{ route('krama.aspirations.show', $asp) }}" class="font-medium text-ink hover:text-primary">{{ $asp->title }}</a>
                            @if($asp->meeting)
                                <div class="text-xs text-muted mt-0.5">Dijadwalkan: {{ $asp->meeting->title }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-xs text-muted">{{ $asp->category?->name }}</td>
                        <td class="px-4 py-3.5 text-xs text-muted whitespace-nowrap">{{ $asp->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3.5"><x-ui.badge :status="$asp->status" /></td>
                        <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('krama.aspirations.show', $asp) }}" class="text-xs font-medium text-primary hover:underline">Detail</a>
                            @if($asp->isEditableByOwner())
                                <a href="{{ route('krama.aspirations.edit', $asp) }}" class="text-xs font-medium text-ink hover:underline">Ubah</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="p-4 border-t border-line">
                {{ $aspirations->links() }}
            </div>
        @endif
    </x-ui.card>
</x-layouts.app>
