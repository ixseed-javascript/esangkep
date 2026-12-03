<x-layouts.app title="Ubah Keputusan Bersama" breadcrumb="Keputusan Bersama / Ubah">
    <div class="max-w-3xl">
        <x-ui.card title="Perbarui Keputusan Bersama">
            <form method="POST" action="{{ route('admin.decisions.update', $decision) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-ui.select label="Sangkep Terkait" name="meeting_id" required>
                    @foreach($meetings as $meeting)
                        <option value="{{ $meeting->id }}" @selected(old('meeting_id', $decision->meeting_id) == $meeting->id)>
                            {{ $meeting->meeting_date->format('d/m/Y') }} - {{ $meeting->title }}
                        </option>
                    @endforeach
                </x-ui.select>

                <x-ui.input label="Judul Keputusan" name="title" :value="$decision->title" required />
                <x-ui.textarea label="Uraian Keputusan" name="description" :value="$decision->description" rows="4" required />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.input label="Tanggal Keputusan" name="decision_date" type="date" :value="$decision->decision_date?->format('Y-m-d')" required />
                    <x-ui.select label="Visibilitas" name="visibility" required>
                        <option value="published" @selected(old('visibility', $decision->visibility) === 'published')>Dipublikasikan ke Krama</option>
                        <option value="internal" @selected(old('visibility', $decision->visibility) === 'internal')>Internal Pengurus</option>
                    </x-ui.select>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.select label="Penanggung Jawab Utama" name="responsible_person_id">
                        <option value="">-- Pilih Penanggung Jawab --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" @selected(old('responsible_person_id', $decision->responsible_person_id) == $u->id)>{{ $u->name }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.input label="Target Selesai" name="target_date" type="date" :value="$decision->target_date?->format('Y-m-d')" />
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <x-ui.button type="submit">Simpan Perubahan</x-ui.button>
                    <x-ui.button href="{{ route('admin.decisions.show', $decision) }}" variant="secondary">Kembali</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
