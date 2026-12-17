<x-layouts.app title="Keputusan Bersama" breadcrumb="Pengurus Banjar / Keputusan Bersama">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-muted">Dokumentasi keputusan kolektif hasil musyawarah Banjar beserta persentase tindak lanjutnya.</p>
        <x-ui.button href="{{ route('admin.decisions.create') }}" icon="plus">Catat Keputusan Baru</x-ui.button>
    </div>

    <x-ui.card :padding="false">
        <div class="p-4 border-b border-line">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul keputusan..." class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <select name="meeting_id" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Sangkep</option>
                    @foreach($meetings as $m)
                        <option value="{{ $m->id }}" @selected(request('meeting_id') == $m->id)>{{ $m->title }}</option>
                    @endforeach
                </select>
                <select name="visibility" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Visibilitas</option>
                    <option value="published" @selected(request('visibility') === 'published')>Dipublikasikan</option>
                    <option value="internal" @selected(request('visibility') === 'internal')>Internal Pengurus</option>
                </select>
                <div class="flex gap-2">
                    <x-ui.button type="submit" variant="secondary" class="flex-1">Filter</x-ui.button>
                    @if(request()->hasAny(['search', 'meeting_id', 'visibility']))
                        <x-ui.button href="{{ route('admin.decisions.index') }}" variant="ghost">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </div>

        @if($decisions->isEmpty())
            <x-ui.empty-state title="Belum ada keputusan tercatat" description="Catat keputusan baru dari hasil musyawarah Sangkep." />
        @else
            <x-ui.table>
                <x-slot:head>
                    <th class="px-6 py-3">Keputusan</th>
                    <th class="px-4 py-3">Penanggung Jawab</th>
                    <th class="px-4 py-3">Tanggal &amp; Target</th>
                    <th class="px-4 py-3 w-44">Progres</th>
                    <th class="px-4 py-3">Visibilitas</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </x-slot:head>
                @foreach($decisions as $decision)
                    <tr class="hover:bg-ivory/50 transition">
                        <td class="px-6 py-3.5">
                            <a href="{{ route('admin.decisions.show', $decision) }}" class="font-medium text-ink hover:text-primary">{{ $decision->title }}</a>
                            <div class="text-xs text-muted mt-0.5">{{ $decision->meeting?->title }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-ink">{{ $decision->responsiblePerson?->name ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            <div class="text-ink">{{ $decision->decision_date->translatedFormat('d M Y') }}</div>
                            <div class="text-muted">Target: {{ $decision->target_date?->translatedFormat('d M Y') ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3.5"><x-ui.progress-bar :value="$decision->average_progress" /></td>
                        <td class="px-4 py-3.5"><x-ui.badge :status="$decision->visibility" /></td>
                        <td class="px-6 py-3.5 text-right whitespace-nowrap">
                            <x-ui.button href="{{ route('admin.decisions.show', $decision) }}" variant="secondary" size="sm">Detail</x-ui.button>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="p-4 border-t border-line">
                {{ $decisions->links() }}
            </div>
        @endif
    </x-ui.card>
</x-layouts.app>
