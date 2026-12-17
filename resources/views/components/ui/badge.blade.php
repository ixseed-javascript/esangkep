@props([
    'status' => 'default',
    'label' => null,
])

@php
    $map = [
        // Aspirations
        'submitted' => ['bg-slate-100 text-slate-700 border-slate-200', 'Diajukan'],
        'under_review' => ['bg-amber-50 text-amber-800 border-amber-200', 'Sedang Ditinjau'],
        'accepted' => ['bg-sage text-forest border-primary/20', 'Diterima'],
        'rejected' => ['bg-red-50 text-red-700 border-red-200', 'Ditolak'],
        'scheduled' => ['bg-sky-50 text-sky-700 border-sky-200', 'Dijadwalkan Sangkep'],
        'completed' => ['bg-emerald-50 text-emerald-800 border-emerald-200', 'Selesai'],

        // Meetings
        'upcoming' => ['bg-sky-50 text-sky-700 border-sky-200', 'Akan Datang'],
        'cancelled' => ['bg-red-50 text-red-700 border-red-200', 'Dibatalkan'],

        // Action Items
        'not_started' => ['bg-slate-100 text-slate-700 border-slate-200', 'Belum Dimulai'],
        'in_progress' => ['bg-amber-50 text-amber-800 border-amber-200', 'Sedang Berjalan'],
        'delayed' => ['bg-terracotta/15 text-terracotta border-terracotta/30', 'Terlambat'],

        // Visibility
        'published' => ['bg-sage text-forest border-primary/20', 'Dipublikasikan'],
        'public' => ['bg-sage text-forest border-primary/20', 'Terbuka'],
        'internal' => ['bg-slate-100 text-slate-600 border-slate-200', 'Internal Pengurus'],
        'private' => ['bg-slate-100 text-slate-600 border-slate-200', 'Privat'],

        // General
        'active' => ['bg-sage text-forest border-primary/20', 'Aktif'],
        'inactive' => ['bg-red-50 text-red-700 border-red-200', 'Nonaktif'],
        'overdue' => ['bg-red-50 text-red-700 border-red-200', 'Melewati Batas'],
    ];

    [$classes, $defaultLabel] = $map[$status] ?? ['bg-slate-100 text-slate-700 border-slate-200', ucfirst(str_replace('_', ' ', $status))];
    $text = $label ?? $defaultLabel;
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center justify-center text-center px-3 py-1 rounded-full text-xs font-medium leading-tight border {$classes}"]) }}>
    {{ $text }}
</span>
