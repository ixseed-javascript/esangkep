<x-layouts.app title="Tindak Lanjut Keputusan" breadcrumb="Pengurus Banjar / Tindak Lanjut">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-muted">Pantau pelaksanaan rencana tindak lanjut dari setiap keputusan Sangkep dan deteksi keterlambatan.</p>
    </div>

    <x-ui.card :padding="false">
        <div class="p-4 border-b border-line">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tugas atau keputusan..." class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <select name="status" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\ActionItem::statusLabels() as $k => $v)
                        <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                    @endforeach
                    <option value="overdue" @selected(request('status') === 'overdue')>Melewati Batas Waktu</option>
                </select>
                <select name="assigned_to" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Pelaksana</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected(request('assigned_to') == $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="due_date" value="{{ request('due_date') }}" title="Batas waktu sebelum tanggal" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <div class="flex gap-2">
                    <x-ui.button type="submit" variant="secondary" class="flex-1">Filter</x-ui.button>
                    @if(request()->hasAny(['search', 'status', 'assigned_to', 'due_date']))
                        <x-ui.button href="{{ route('admin.follow-ups.index') }}" variant="ghost">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </div>

        @if($actionItems->isEmpty())
            <x-ui.empty-state title="Tidak ada item tindak lanjut" description="Belum ada tindak lanjut yang sesuai dengan filter." />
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
                            <a href="{{ route('admin.follow-ups.show', $item) }}" class="font-medium text-ink hover:text-primary">{{ $item->title }}</a>
                            <div class="text-xs text-muted mt-0.5">{{ $item->decision?->title }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-ink">{{ $item->assignee?->name ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            <div class="{{ $item->is_overdue ? 'text-red-600 font-semibold' : 'text-ink' }}">
                                {{ $item->due_date?->translatedFormat('d M Y') ?? '-' }}
                            </div>
                            <div class="text-muted">Update: {{ $item->progressUpdates->first()?->created_at?->diffForHumans() ?? 'Belum ada' }}</div>
                        </td>
                        <td class="px-4 py-3.5"><x-ui.progress-bar :value="$item->progress_percentage" /></td>
                        <td class="px-4 py-3.5 space-x-1 whitespace-nowrap">
                            <x-ui.badge :status="$item->status" />
                            @if($item->is_overdue)
                                <x-ui.badge status="overdue" />
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <x-ui.button href="{{ route('admin.follow-ups.show', $item) }}" variant="secondary" size="sm">Detail</x-ui.button>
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
