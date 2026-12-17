<x-layouts.app title="Data Krama" breadcrumb="Pengurus Banjar / Data Krama">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-muted">Kelola akun Krama dan Pengurus Banjar yang memiliki akses ke platform E-Sangkep.</p>
        <x-ui.button href="{{ route('admin.members.create') }}" icon="plus">Tambah Akun Krama</x-ui.button>
    </div>

    <x-ui.card :padding="false">
        <div class="p-4 border-b border-line">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, telepon..." class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                <select name="role" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Peran</option>
                    <option value="admin" @selected(request('role') === 'admin')>Pengurus Banjar</option>
                    <option value="krama" @selected(request('role') === 'krama')>Krama Banjar</option>
                </select>
                <select name="status" class="rounded-xl border border-line px-3.5 py-2 text-sm focus:border-primary focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                </select>
                <div class="flex gap-2">
                    <x-ui.button type="submit" variant="secondary" class="flex-1">Filter</x-ui.button>
                    @if(request()->hasAny(['search', 'role', 'status']))
                        <x-ui.button href="{{ route('admin.members.index') }}" variant="ghost">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </div>

        @if($members->isEmpty())
            <x-ui.empty-state title="Tidak ada data krama" description="Coba ubah kata kunci pencarian atau tambahkan akun baru." />
        @else
            <x-ui.table>
                <x-slot:head>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-4 py-3">Email &amp; Telepon</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </x-slot:head>
                @foreach($members as $member)
                    <tr class="hover:bg-ivory/50 transition">
                        <td class="px-6 py-3.5">
                            <div class="font-medium text-ink">{{ $member->name }}</div>
                            <div class="text-xs text-muted truncate max-w-xs">{{ $member->address ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            <div class="text-ink">{{ $member->email }}</div>
                            <div class="text-muted">{{ $member->phone ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs font-medium">
                            <span class="px-2.5 py-1 rounded-lg {{ $member->isAdmin() ? 'bg-forest/10 text-forest' : 'bg-ivory text-ink border border-line' }}">
                                {{ $member->roleLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5">
                            <x-ui.badge :status="$member->is_active ? 'active' : 'inactive'" />
                        </td>
                        <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.members.edit', $member) }}" class="text-xs font-medium text-primary hover:underline">Ubah</a>
                            @if($member->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.members.toggle', $member) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-medium text-muted hover:text-ink">
                                        {{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="p-4 border-t border-line">
                {{ $members->links() }}
            </div>
        @endif
    </x-ui.card>
</x-layouts.app>
