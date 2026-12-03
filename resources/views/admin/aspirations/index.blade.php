<x-layouts.app title="Aspirasi Warga" breadcrumb="Pengurus Banjar / Aspirasi">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-muted">Tinjau, verifikasi, beri tanggapan, dan jadwalkan aspirasi krama ke dalam Agenda Sangkep.</p>
        <x-ui.button href="{{ route('admin.aspirations.categories') }}" variant="secondary">Kelola Kategori</x-ui.button>
    </div>

    <x-ui.card :padding="false">
        <div class="p-4 border-b border-line">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau pengusul..." class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <select name="category_id" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Aspiration::statusLabels() as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="date" name="date" value="{{ request('date') }}" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <div class="flex gap-2">
                    <x-ui.button type="submit" variant="secondary" class="flex-1">Filter</x-ui.button>
                    @if(request()->hasAny(['search', 'category_id', 'status', 'date']))
                        <x-ui.button href="{{ route('admin.aspirations.index') }}" variant="ghost">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </div>

        @if($aspirations->isEmpty())
            <x-ui.empty-state title="Tidak ada aspirasi ditemukan" description="Belum ada aspirasi yang sesuai dengan filter Anda." />
        @else
            <x-ui.table>
                <x-slot:head>
                    <th class="px-6 py-3">Judul Aspirasi</th>
                    <th class="px-4 py-3">Pengusul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </x-slot:head>
                @foreach($aspirations as $asp)
                    <tr class="hover:bg-ivory/50 transition">
                        <td class="px-6 py-3.5">
                            <a href="{{ route('admin.aspirations.show', $asp) }}" class="font-medium text-ink hover:text-primary">{{ $asp->title }}</a>
                            @if($asp->meeting)
                                <div class="text-xs text-muted mt-0.5">Sangkep: {{ $asp->meeting->title }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-xs text-ink">{{ $asp->user?->name }}</td>
                        <td class="px-4 py-3.5 text-xs text-muted">{{ $asp->category?->name }}</td>
                        <td class="px-4 py-3.5 text-xs text-muted whitespace-nowrap">{{ $asp->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3.5"><x-ui.badge :status="$asp->status" /></td>
                        <td class="px-6 py-3.5 text-right">
                            <x-ui.button href="{{ route('admin.aspirations.show', $asp) }}" variant="secondary" size="sm">Tinjau</x-ui.button>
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
