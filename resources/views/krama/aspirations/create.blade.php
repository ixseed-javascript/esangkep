<x-layouts.app title="Ajukan Aspirasi" breadcrumb="Aspirasi Saya / Ajukan">
    <div class="max-w-2xl">
        <x-ui.card title="Formulir Pengajuan Aspirasi Krama" subtitle="Sampaikan usulan, keluhan, atau masukan untuk dibahas dalam musyawarah Banjar.">
            <form method="POST" action="{{ route('krama.aspirations.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <x-ui.input label="Judul Aspirasi" name="title" placeholder="Contoh: Perbaikan Lampu Jalan Gang Melati" required />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.select label="Kategori" name="category_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </x-ui.select>

                    <x-ui.select label="Preferensi Visibilitas" name="visibility" required>
                        <option value="public" @selected(old('visibility', 'public') === 'public')>Terbuka (Dapat dilihat warga setelah disetujui)</option>
                        <option value="private" @selected(old('visibility') === 'private')>Privat (Hanya Pengurus Banjar)</option>
                    </x-ui.select>
                </div>

                <x-ui.textarea label="Uraian Lengkap Aspirasi" name="description" rows="5" placeholder="Jelaskan lokasi, permasalahan, atau usulan solusi secara jelas..." required />

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5">Lampiran Pendukung (Opsional: Foto/PDF, maks. 5 MB)</label>
                    <input type="file" name="attachment" class="block w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-medium file:bg-sage file:text-forest hover:file:bg-sage/80">
                    @error('attachment')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <x-ui.button type="submit">Kirim Aspirasi</x-ui.button>
                    <x-ui.button href="{{ route('krama.aspirations.index') }}" variant="secondary">Batal</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
