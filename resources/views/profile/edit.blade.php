<x-layouts.app title="Profil & Pengaturan" breadcrumb="Beranda / Profil">
    <div class="grid lg:grid-cols-2 gap-6">
        <x-ui.card title="Informasi Pribadi" subtitle="Perbarui data kontak dan alamat tempat tinggal Anda.">
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-ui.input label="Nama Lengkap" name="name" :value="$user->name" required />

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5">Alamat Email</label>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-xl border border-line bg-ivory px-3.5 py-2.5 text-sm text-muted cursor-not-allowed">
                    <p class="mt-1 text-xs text-muted">Hubungi Pengurus Banjar jika perlu mengubah alamat email.</p>
                </div>

                <x-ui.input label="Nomor Telepon / WhatsApp" name="phone" :value="$user->phone" placeholder="0812..." />
                <x-ui.textarea label="Alamat Lengkap" name="address" :value="$user->address" rows="3" />

                <div class="pt-2">
                    <x-ui.button type="submit">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>

        <x-ui.card title="Keamanan Akun" subtitle="Ubah kata sandi akun Anda secara berkala.">
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-ui.input label="Kata Sandi Saat Ini" name="current_password" type="password" required />
                <x-ui.input label="Kata Sandi Baru" name="password" type="password" hint="Minimal 8 karakter." required />
                <x-ui.input label="Konfirmasi Kata Sandi Baru" name="password_confirmation" type="password" required />

                <div class="pt-2">
                    <x-ui.button type="submit" variant="forest">Perbarui Kata Sandi</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
