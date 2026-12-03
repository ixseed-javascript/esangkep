<x-layouts.app title="Ubah Akun Krama" breadcrumb="Data Krama / Ubah">
    <div class="max-w-2xl">
        <x-ui.card title="Perbarui Data Akun" subtitle="Perbarui informasi profil, peran, atau kata sandi pengguna.">
            <form method="POST" action="{{ route('admin.members.update', $member) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-ui.input label="Nama Lengkap" name="name" :value="$member->name" required />
                <x-ui.input label="Alamat Email" name="email" type="email" :value="$member->email" required />
                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.input label="Kata Sandi Baru (Opsional)" name="password" type="password" hint="Kosongkan jika tidak ingin mengubah." />
                    <x-ui.input label="Konfirmasi Kata Sandi" name="password_confirmation" type="password" />
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.input label="Nomor Telepon" name="phone" :value="$member->phone" />
                    <x-ui.select label="Peran Pengguna" name="role" required>
                        <option value="krama" @selected(old('role', $member->role) === 'krama')>Krama Banjar</option>
                        <option value="admin" @selected(old('role', $member->role) === 'admin')>Pengurus Banjar (Admin)</option>
                    </x-ui.select>
                </div>
                <x-ui.textarea label="Alamat" name="address" :value="$member->address" rows="3" />
                <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active)) class="rounded border-line text-primary focus:ring-primary/30">
                    <span>Akun aktif</span>
                </label>

                <div class="pt-3 flex items-center gap-3">
                    <x-ui.button type="submit">Simpan Perubahan</x-ui.button>
                    <x-ui.button href="{{ route('admin.members.index') }}" variant="secondary">Kembali</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
