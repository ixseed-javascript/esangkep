<x-layouts.app title="Tambah Akun Krama" breadcrumb="Data Krama / Tambah">
    <div class="max-w-2xl">
        <x-ui.card title="Formulir Akun Baru" subtitle="Buat akun baru untuk Krama atau Pengurus Banjar.">
            <form method="POST" action="{{ route('admin.members.store') }}" class="space-y-4">
                @csrf
                <x-ui.input label="Nama Lengkap" name="name" required />
                <x-ui.input label="Alamat Email" name="email" type="email" required />
                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.input label="Kata Sandi" name="password" type="password" hint="Minimal 8 karakter." required />
                    <x-ui.input label="Konfirmasi Kata Sandi" name="password_confirmation" type="password" required />
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.input label="Nomor Telepon" name="phone" placeholder="0812..." />
                    <x-ui.select label="Peran Pengguna" name="role" required>
                        <option value="krama" @selected(old('role') === 'krama')>Krama Banjar</option>
                        <option value="admin" @selected(old('role') === 'admin')>Pengurus Banjar (Admin)</option>
                    </x-ui.select>
                </div>
                <x-ui.textarea label="Alamat" name="address" rows="3" />
                <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-line text-primary focus:ring-primary/30">
                    <span>Akun aktif (dapat masuk ke sistem)</span>
                </label>

                <div class="pt-3 flex items-center gap-3">
                    <x-ui.button type="submit">Simpan Akun</x-ui.button>
                    <x-ui.button href="{{ route('admin.members.index') }}" variant="secondary">Batal</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
