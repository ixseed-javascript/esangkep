<x-layouts.app title="Ubah Aspirasi" breadcrumb="Aspirasi Saya / Ubah">
    <div class="max-w-2xl">
        <x-ui.card title="Perbarui Aspirasi" subtitle="Anda hanya dapat mengubah aspirasi selama masih berstatus Diajukan.">
            <form method="POST" action="{{ route('krama.aspirations.update', $aspiration) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <x-ui.input label="Judul Aspirasi" name="title" :value="$aspiration->title" required />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.select label="Kategori" name="category_id" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $aspiration->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </x-ui.select>

                    <x-ui.select label="Preferensi Visibilitas" name="visibility" required>
                        <option value="public" @selected(old('visibility', $aspiration->visibility) === 'public')>Terbuka</option>
                        <option value="private" @selected(old('visibility', $aspiration->visibility) === 'private')>Privat</option>
                    </x-ui.select>
                </div>

                <x-ui.textarea label="Uraian Lengkap Aspirasi" name="description" :value="$aspiration->description" rows="5" required />

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5">Ganti Lampiran (Opsional)</label>
                    <input type="file" name="attachment" class="block w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-medium file:bg-sage file:text-forest hover:file:bg-sage/80">
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <x-ui.button type="submit">Simpan Perubahan</x-ui.button>
                    <x-ui.button href="{{ route('krama.aspirations.show', $aspiration) }}" variant="secondary">Batal</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
