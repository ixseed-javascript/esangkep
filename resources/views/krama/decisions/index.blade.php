<x-layouts.app title="Keputusan Bersama" breadcrumb="Portal Krama / Keputusan Bersama">
    <p class="text-sm text-muted">Daftar keputusan kolektif hasil Sangkep Banjar yang dipublikasikan beserta progres pelaksanaannya.</p>

    <x-ui.card :padding="false">
        <div class="p-4 border-b border-line">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul keputusan..." class="flex-1 rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <x-ui.button type="submit" variant="secondary">Cari</x-ui.button>
                @if(request('search'))
                    <x-ui.button href="{{ route('krama.decisions.index') }}" variant="ghost">Reset</x-ui.button>
                @endif
            </form>
        </div>

        @if($decisions->isEmpty())
            <x-ui.empty-state title="Belum ada keputusan" description="Belum ada keputusan bersama yang dipublikasikan." />
        @else
            <x-ui.table>
                <x-slot:head>
                    <th class="px-6 py-3">Keputusan</th>
                    <th class="px-4 py-3">Penanggung Jawab</th>
                    <th class="px-4 py-3">Target Selesai</th>
                    <th class="px-4 py-3 w-48">Progres</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </x-slot:head>
                @foreach($decisions as $decision)
                    <tr class="hover:bg-ivory/50 transition">
                        <td class="px-6 py-3.5">
                            <a href="{{ route('krama.decisions.show', $decision) }}" class="font-medium text-ink hover:text-primary">{{ $decision->title }}</a>
                            <div class="text-xs text-muted mt-0.5">{{ $decision->meeting?->title }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-ink">{{ $decision->responsiblePerson?->name ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-xs text-muted whitespace-nowrap">{{ $decision->target_date?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3.5"><x-ui.progress-bar :value="$decision->average_progress" /></td>
                        <td class="px-6 py-3.5 text-right">
                            <x-ui.button href="{{ route('krama.decisions.show', $decision) }}" variant="secondary" size="sm">Detail</x-ui.button>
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
