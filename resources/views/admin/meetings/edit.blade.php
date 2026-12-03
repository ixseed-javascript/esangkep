<x-layouts.app title="Ubah Jadwal Sangkep" breadcrumb="Agenda Sangkep / Ubah">
    <div class="max-w-3xl">
        <x-ui.card title="Perbarui Jadwal Sangkep">
            <form method="POST" action="{{ route('admin.meetings.update', $meeting) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-ui.input label="Judul Sangkep" name="title" :value="$meeting->title" required />
                <x-ui.textarea label="Deskripsi Singkat" name="description" :value="$meeting->description" rows="3" />

                <div class="grid sm:grid-cols-3 gap-4">
                    <x-ui.input label="Tanggal Pelaksanaan" name="meeting_date" type="date" :value="$meeting->meeting_date?->format('Y-m-d')" required />
                    <x-ui.input label="Waktu Mulai (WITA)" name="start_time" type="time" :value="substr($meeting->start_time, 0, 5)" required />
                    <x-ui.input label="Lokasi" name="location" :value="$meeting->location" required />
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <x-ui.select label="Jenis Sangkep" name="meeting_type" required>
                        @foreach(\App\Models\Meeting::typeLabels() as $k => $v)
                            <option value="{{ $k }}" @selected(old('meeting_type', $meeting->meeting_type) === $k)>{{ $v }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.select label="Status" name="status" required>
                        @foreach(\App\Models\Meeting::statusLabels() as $k => $v)
                            <option value="{{ $k }}" @selected(old('status', $meeting->status) === $k)>{{ $v }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.select label="Visibilitas Publikasi" name="visibility" required>
                        <option value="published" @selected(old('visibility', $meeting->visibility) === 'published')>Dipublikasikan ke Krama</option>
                        <option value="internal" @selected(old('visibility', $meeting->visibility) === 'internal')>Internal Pengurus</option>
                    </x-ui.select>
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <x-ui.button type="submit">Simpan Perubahan</x-ui.button>
                    <x-ui.button href="{{ route('admin.meetings.show', $meeting) }}" variant="secondary">Kembali</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
