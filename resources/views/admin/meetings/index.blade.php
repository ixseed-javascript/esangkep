<x-layouts.app title="Agenda Sangkep" breadcrumb="Pengurus Banjar / Agenda Sangkep">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-muted">Kelola jadwal sangkep, susunan agenda pembahasan, dan notulensi hasil musyawarah.</p>
        <x-ui.button href="{{ route('admin.meetings.create') }}" icon="plus">Buat Agenda Sangkep</x-ui.button>
    </div>

    <x-ui.card :padding="false">
        <div class="p-4 border-b border-line">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau lokasi..." class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <select name="meeting_type" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Jenis Sangkep</option>
                    @foreach(\App\Models\Meeting::typeLabels() as $k => $v)
                        <option value="{{ $k }}" @selected(request('meeting_type') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Meeting::statusLabels() as $k => $v)
                        <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <x-ui.button type="submit" variant="secondary" class="flex-1">Filter</x-ui.button>
                    @if(request()->hasAny(['search', 'meeting_type', 'status']))
                        <x-ui.button href="{{ route('admin.meetings.index') }}" variant="ghost">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </div>

        @if($meetings->isEmpty())
            <x-ui.empty-state title="Belum ada jadwal Sangkep" description="Buat jadwal musyawarah baru untuk mulai mengelola agenda." />
        @else
            <x-ui.table>
                <x-slot:head>
                    <th class="px-6 py-3">Judul &amp; Lokasi</th>
                    <th class="px-4 py-3">Tanggal &amp; Waktu</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Agenda</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </x-slot:head>
                @foreach($meetings as $meeting)
                    <tr class="hover:bg-ivory/50 transition">
                        <td class="px-6 py-3.5">
                            <a href="{{ route('admin.meetings.show', $meeting) }}" class="font-medium text-ink hover:text-primary">{{ $meeting->title }}</a>
                            <div class="text-xs text-muted mt-0.5">{{ $meeting->location }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            <div class="text-ink font-medium">{{ $meeting->meeting_date->translatedFormat('d M Y') }}</div>
                            <div class="text-muted">{{ substr($meeting->start_time, 0, 5) }} WITA</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-muted">{{ $meeting->typeLabel() }}</td>
                        <td class="px-4 py-3.5 text-xs font-semibold text-ink">{{ $meeting->agendas_count }} item</td>
                        <td class="px-4 py-3.5">
                            <x-ui.badge :status="$meeting->status" />
                        </td>
                        <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.meetings.agendas', $meeting) }}" class="text-xs font-medium text-primary hover:underline">Susun Agenda</a>
                            <a href="{{ route('admin.meetings.show', $meeting) }}" class="text-xs font-medium text-ink hover:underline">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="p-4 border-t border-line">
                {{ $meetings->links() }}
            </div>
        @endif
    </x-ui.card>
</x-layouts.app>
