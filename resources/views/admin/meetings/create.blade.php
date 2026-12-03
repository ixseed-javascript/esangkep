<x-layouts.app title="Buat Agenda Sangkep" breadcrumb="Agenda Sangkep / Buat">
    <div class="max-w-3xl">
        <x-ui.card title="Informasi Jadwal Sangkep" subtitle="Lengkapi detail waktu, lokasi, dan jenis musyawarah.">
            <form method="POST" action="{{ route('admin.meetings.store') }}" class="space-y-4">
                @csrf
                <x-ui.input label="Judul Sangkep" name="title" placeholder="Contoh: Sangkep Rutin Bulan Ini" required />
                <x-ui.textarea label="Deskripsi Singkat" name="description" rows="3" />

                <div class="grid sm:grid-cols-3 gap-4">
                    <x-ui.input label="Tanggal Pelaksanaan" name="meeting_date" type="date" required />
                    <x-ui.input label="Waktu Mulai (WITA)" name="start_time" type="time" value="18:30" required />
                    <x-ui.input label="Lokasi" name="location" value="Bale Banjar Pande" required />
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <x-ui.select label="Jenis Sangkep" name="meeting_type" required>
                        @foreach(\App\Models\Meeting::typeLabels() as $k => $v)
                            <option value="{{ $k }}" @selected(old('meeting_type') === $k)>{{ $v }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.select label="Status" name="status" required>
                        @foreach(\App\Models\Meeting::statusLabels() as $k => $v)
                            <option value="{{ $k }}" @selected(old('status', 'upcoming') === $k)>{{ $v }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.select label="Visibilitas Publikasi" name="visibility" required>
                        <option value="published" @selected(old('visibility', 'published') === 'published')>Dipublikasikan ke Krama</option>
                        <option value="internal" @selected(old('visibility') === 'internal')>Internal Pengurus</option>
                    </x-ui.select>
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <x-ui.button type="submit">Simpan Jadwal</x-ui.button>
                    <x-ui.button href="{{ route('admin.meetings.index') }}" variant="secondary">Batal</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
