<x-layouts.guest title="Masuk">
    <div class="min-h-screen grid lg:grid-cols-2">
        {{-- Left Branding Panel --}}
        <div class="relative bg-forest text-white p-8 sm:p-12 lg:p-16 flex flex-col justify-between overflow-hidden">
            {{-- Subtle Balinese-inspired Geometric Pattern --}}
            <svg class="absolute inset-0 w-full h-full opacity-[0.06] pointer-events-none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="balinese-lattice" width="64" height="64" patternUnits="userSpaceOnUse">
                        <path d="M32 4 L60 32 L32 60 L4 32 Z" fill="none" stroke="#C5A46D" stroke-width="1.2"/>
                        <circle cx="32" cy="32" r="8" fill="none" stroke="#C5A46D" stroke-width="1"/>
                        <path d="M32 0 V12 M32 52 V64 M0 32 H12 M52 32 H64" stroke="#C5A46D" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#balinese-lattice)" />
            </svg>

            <div class="relative z-10 flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-white/10 border border-gold/50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l8-4.5M12 12v9M12 12L4 7.5" />
                    </svg>
                </div>
                <div>
                    <div class="text-xl font-bold tracking-tight">E-Sangkep</div>
                    <div class="text-xs text-white/70">Platform Musyawarah &amp; Transparansi Banjar</div>
                </div>
            </div>

            <div class="relative z-10 my-10 lg:my-0 space-y-5 max-w-md">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-gold/30 text-xs font-medium text-gold">
                    <span>Berlandaskan Nilai Pawongan &bull; Tri Hita Karana</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold leading-tight">
                    Musyawarah Terstruktur, Keputusan Terpantau Bersama.
                </h1>
                <p class="text-sm text-white/80 leading-relaxed">
                    E-Sangkep membantu pengurus dan krama banjar menyampaikan aspirasi, mendokumentasikan hasil sangkep, serta memantau tindak lanjut keputusan secara transparan dan akuntabel.
                </p>
                <div class="pt-2 border-t border-white/15 text-xs text-white/65">
                    Catatan: E-Sangkep adalah platform pendukung administrasi &amp; komunikasi, bukan pengganti mekanisme sangkep adat.
                </div>
            </div>

            <div class="relative z-10 text-xs text-white/60">
                &copy; {{ date('Y') }} E-Sangkep Banjar Pande. Seluruh hak cipta dilindungi.
            </div>
        </div>

        {{-- Right Login Form Panel --}}
        <div class="flex items-center justify-center p-6 sm:p-12 bg-ivory">
            <div class="w-full max-w-md bg-white rounded-2xl border border-line p-8 shadow-xs space-y-6">
                <div>
                    <h2 class="text-2xl font-semibold text-ink">Masuk ke E-Sangkep</h2>
                    <p class="text-sm text-muted mt-1">Gunakan akun krama atau pengurus banjar Anda untuk melanjutkan.</p>
                </div>

                @if(session('status'))
                    <div class="rounded-xl bg-sage border border-primary/20 px-4 py-3 text-xs text-forest">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                    @csrf

                    <x-ui.input
                        label="Alamat Email"
                        name="email"
                        type="email"
                        placeholder="nama@esangkep.test"
                        required
                        autofocus
                    />

                    <x-ui.input
                        label="Kata Sandi"
                        name="password"
                        type="password"
                        placeholder="Masukkan kata sandi"
                        required
                    />

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-xs text-muted cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-line text-primary focus:ring-primary/30">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <x-ui.button type="submit" class="w-full" size="lg">
                        Masuk ke Sistem
                    </x-ui.button>
                </form>

                {{-- Demo Credentials Box --}}
                <div class="rounded-xl bg-ivory border border-line p-4 space-y-2 text-xs">
                    <div class="font-semibold text-ink">Akun Demo Pengembangan Lokal:</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-muted">
                        <div class="bg-white rounded-lg p-2.5 border border-line">
                            <div class="font-semibold text-forest">Pengurus (Admin)</div>
                            <div class="mt-0.5">admin@esangkep.test</div>
                            <div>Sandi: <code class="text-ink">password</code></div>
                        </div>
                        <div class="bg-white rounded-lg p-2.5 border border-line">
                            <div class="font-semibold text-primary">Krama (Warga)</div>
                            <div class="mt-0.5">krama@esangkep.test</div>
                            <div>Sandi: <code class="text-ink">password</code></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.guest>
