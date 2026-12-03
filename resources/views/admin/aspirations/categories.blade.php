<x-layouts.app title="Kategori Aspirasi" breadcrumb="Aspirasi / Kategori">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-ui.card title="Daftar Kategori Aspirasi" :padding="false">
                <x-ui.table>
                    <x-slot:head>
                        <th class="px-6 py-3">Nama Kategori</th>
                        <th class="px-4 py-3">Jumlah Aspirasi</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </x-slot:head>
                    @foreach($categories as $category)
                        <tr>
                            <td class="px-6 py-3.5">
                                <div class="font-medium text-ink">{{ $category->name }}</div>
                                <div class="text-xs text-muted">{{ $category->description ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-sm font-semibold text-ink">{{ $category->aspirations_count }}</td>
                            <td class="px-6 py-3.5 text-right">
                                @if($category->aspirations_count === 0)
                                    <form method="POST" action="{{ route('admin.aspirations.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-muted">Digunakan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </x-ui.table>
            </x-ui.card>
        </div>

        <div>
            <x-ui.card title="Tambah Kategori Baru">
                <form method="POST" action="{{ route('admin.aspirations.categories.store') }}" class="space-y-4">
                    @csrf
                    <x-ui.input label="Nama Kategori" name="name" required />
                    <x-ui.textarea label="Deskripsi" name="description" rows="3" />
                    <div class="flex gap-2">
                        <x-ui.button type="submit" class="flex-1">Tambah</x-ui.button>
                        <x-ui.button href="{{ route('admin.aspirations.index') }}" variant="secondary">Kembali</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
