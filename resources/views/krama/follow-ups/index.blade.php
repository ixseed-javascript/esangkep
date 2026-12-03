<x-layouts.app title="Tindak Lanjut Keputusan" breadcrumb="Portal Krama / Tindak Lanjut">
    <p class="text-sm text-muted">Pantau perkembangan pelaksanaan keputusan Banjar. Jika Anda ditunjuk sebagai pelaksana, Anda dapat melaporkan progres terbaru.</p>

    <x-ui.card :padding="false">
        <div class="p-4 border-b border-line">
            <form method="GET" class="grid sm:grid-cols-3 gap-3">
                <select name="status" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\ActionItem::statusLabels() as $k => $v)
                        <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                    @endforeach
                    <option value="overdue" @selected(request('status') === 'overdue')>Melewati Batas Waktu</option>
                </select>
                <label class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-line text-sm text-ink cursor-pointer">
                    <input type="checkbox" name="mine" value="1" @checked(request('mine')) class="rounded border-line text-primary focus:ring-primary/30">
                    <span>Hanya Tugas Saya</span>
                </label>
                <div class="flex gap-2">
                    <x-ui.button type="submit" variant="secondary" class="flex-1">Filter</x-ui.button>
                    @if(request()->hasAny(['status', 'mine']))
                        <x-ui.button href="{{ route('krama.follow-ups.index') }}" variant="ghost">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </div>

        @if($actionItems->isEmpty())
            <x-ui.empty-state title="Tidak ada item tindak lanjut" description="Belum ada data tindak lanjut yang sesuai dengan filter." />
        @else
            <x-ui.table>
                <x-slot:head>
                    <th class="px-6 py-3">Tindak Lanjut &amp; Keputusan</th>
                    <th class="px-4 py-3">Pelaksana</th>
                    <th class="px-4 py-3">Batas Waktu</th>
                    <th class="px-4 py-3 w-44">Progres</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </x-slot:head>
                @foreach($actionItems as $item)
                    <tr class="hover:bg-ivory/50 transition">
                        <td class="px-6 py-3.5">
                            <a href="{{ route('krama.follow-ups.show', $item) }}" class="font-medium text-ink hover:text-primary">{{ $item->title }}</a>
                            <div class="text-xs text-muted mt-0.5">{{ $item->decision?->title }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-ink">
                            {{ $item->assignee?->name ?? '-' }}
                            @if($item->assigned_to === auth()->id())
                                <span class="ml-1 text-[11px] font-semibold text-primary">(Anda)</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap {{ $item->is_overdue ? 'text-red-600 font-semibold' : 'text-muted' }}">
                            {{ $item->due_date?->translatedFormat('d M Y') ?? '-' }}
                        </td>
                        <td class="px-4 py-3.5"><x-ui.progress-bar :value="$item->progress_percentage" /></td>
                        <td class="px-4 py-3.5 space-x-1 whitespace-nowrap">
                            <x-ui.badge :status="$item->status" />
                            @if($item->is_overdue)
                                <x-ui.badge status="overdue" />
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <x-ui.button href="{{ route('krama.follow-ups.show', $item) }}" variant="secondary" size="sm">
                                {{ $item->assigned_to === auth()->id() ? 'Perbarui' : 'Detail' }}
                            </x-ui.button>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="p-4 border-t border-line">
                {{ $actionItems->links() }}
            </div>
        @endif
    </x-ui.card>
</x-layouts.app>
