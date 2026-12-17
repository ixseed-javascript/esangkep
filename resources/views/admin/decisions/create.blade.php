<x-layouts.app title="Catat Keputusan Bersama" breadcrumb="Keputusan Bersama / Buat">
    <div class="max-w-3xl" x-data="{ items: [{ title: '', assigned_to: '', due_date: '' }] }">
        <x-ui.card title="Formulir Keputusan Sangkep" subtitle="Catat keputusan resmi dan tentukan rencana tindak lanjutnya.">
            <form method="POST" action="{{ route('admin.decisions.store') }}" class="space-y-5">
                @csrf

                <x-ui.select label="Sangkep Terkait" name="meeting_id" required>
                    <option value="">-- Pilih Sangkep --</option>
                    @foreach($meetings as $meeting)
                        <option value="{{ $meeting->id }}" @selected(old('meeting_id', $selectedMeetingId) == $meeting->id)>
                            {{ $meeting->meeting_date->format('d/m/Y') }} - {{ $meeting->title }}
                        </option>
                    @endforeach
                </x-ui.select>

                <x-ui.input label="Judul Keputusan" name="title" placeholder="Contoh: Perbaikan Saluran Drainase Gang Melati" required />
                <x-ui.textarea label="Uraian Keputusan" name="description" rows="4" required />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.input label="Tanggal Keputusan" name="decision_date" type="date" value="{{ date('Y-m-d') }}" required />
                    <x-ui.select label="Visibilitas" name="visibility" required>
                        <option value="published" @selected(old('visibility', 'published') === 'published')>Dipublikasikan ke Krama</option>
                        <option value="internal" @selected(old('visibility') === 'internal')>Internal Pengurus</option>
                    </x-ui.select>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-ui.select label="Penanggung Jawab Utama" name="responsible_person_id">
                        <option value="">-- Pilih Penanggung Jawab --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" @selected(old('responsible_person_id') == $u->id)>{{ $u->name }} ({{ $u->roleLabel() }})</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.input label="Target Selesai" name="target_date" type="date" />
                </div>

                {{-- Dynamic Action Items --}}
                <div class="pt-4 border-t border-line space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-ink">Rencana Tindak Lanjut Awal</h3>
                            <p class="text-xs text-muted">Tambahkan satu atau lebih langkah pelaksanaan keputusan ini.</p>
                        </div>
                        <button type="button" @click="items.push({ title: '', assigned_to: '', due_date: '' })" class="inline-flex items-center gap-1 text-xs font-medium text-primary hover:underline leading-none cursor-pointer">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                            </svg>
                            <span>Tambah Langkah</span>
                        </button>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-3.5 rounded-xl border border-line bg-ivory/50 grid sm:grid-cols-12 gap-3 items-end">
                            <div class="sm:col-span-5">
                                <label class="block text-xs font-medium text-ink mb-1">Judul Tindak Lanjut</label>
                                <input type="text" :name="`action_items[${index}][title]`" x-model="item.title" placeholder="Contoh: Pengadaan material..." class="w-full rounded-xl border border-line bg-white px-3 py-2 text-sm focus:border-primary focus:outline-none">
                            </div>
                            <div class="sm:col-span-4">
                                <label class="block text-xs font-medium text-ink mb-1">Pelaksana</label>
                                <select :name="`action_items[${index}][assigned_to]`" x-model="item.assigned_to" class="w-full rounded-xl border border-line bg-white px-3 py-2 text-sm focus:border-primary focus:outline-none">
                                    <option value="">Sama dengan PJ Utama</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-ink mb-1">Batas Waktu</label>
                                <input type="date" :name="`action_items[${index}][due_date]`" x-model="item.due_date" class="w-full rounded-xl border border-line bg-white px-3 py-2 text-sm focus:border-primary focus:outline-none">
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" x-show="items.length > 1" @click="items.splice(index, 1)" class="text-xs text-red-600 hover:underline py-2">Hapus</button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <x-ui.button type="submit">Simpan Keputusan</x-ui.button>
                    <x-ui.button href="{{ route('admin.decisions.index') }}" variant="secondary">Batal</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
