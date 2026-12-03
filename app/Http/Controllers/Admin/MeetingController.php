<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Aspiration;
use App\Models\Meeting;
use App\Models\MeetingAgenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MeetingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Meeting::withCount(['agendas', 'decisions', 'aspirations']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($type = $request->string('meeting_type')->trim()->value()) {
            $query->where('meeting_type', $type);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        $meetings = $query->orderByDesc('meeting_date')->paginate(10)->withQueryString();

        return view('admin.meetings.index', compact('meetings'));
    }

    public function create(): View
    {
        return view('admin.meetings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'meeting_date' => ['required', 'date'],
            'start_time' => ['required'],
            'location' => ['required', 'string', 'max:255'],
            'meeting_type' => ['required', Rule::in(array_keys(Meeting::typeLabels()))],
            'status' => ['required', Rule::in(array_keys(Meeting::statusLabels()))],
            'visibility' => ['required', Rule::in([Meeting::VISIBILITY_PUBLISHED, Meeting::VISIBILITY_INTERNAL])],
        ], [
            'title.required' => 'Judul Sangkep wajib diisi.',
            'meeting_date.required' => 'Tanggal pelaksanaan wajib diisi.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'location.required' => 'Lokasi pelaksanaan wajib diisi.',
        ]);

        $meeting = Meeting::create($validated + ['created_by' => auth()->id()]);

        ActivityLog::record('meeting.create', "Membuat jadwal Sangkep \"{$meeting->title}\".");

        return redirect()->route('admin.meetings.show', $meeting)->with('success', 'Jadwal Sangkep berhasil dibuat.');
    }

    public function show(Meeting $meeting): View
    {
        $meeting->load(['creator', 'agendas.aspiration', 'aspirations.user', 'decisions.actionItems']);

        return view('admin.meetings.show', compact('meeting'));
    }

    public function edit(Meeting $meeting): View
    {
        return view('admin.meetings.edit', compact('meeting'));
    }

    public function update(Request $request, Meeting $meeting): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'meeting_date' => ['required', 'date'],
            'start_time' => ['required'],
            'location' => ['required', 'string', 'max:255'],
            'meeting_type' => ['required', Rule::in(array_keys(Meeting::typeLabels()))],
            'status' => ['required', Rule::in(array_keys(Meeting::statusLabels()))],
            'visibility' => ['required', Rule::in([Meeting::VISIBILITY_PUBLISHED, Meeting::VISIBILITY_INTERNAL])],
        ]);

        $meeting->update($validated);

        ActivityLog::record('meeting.update', "Memperbarui jadwal Sangkep \"{$meeting->title}\".");

        return redirect()->route('admin.meetings.show', $meeting)->with('success', 'Data Sangkep berhasil diperbarui.');
    }

    public function destroy(Meeting $meeting): RedirectResponse
    {
        $title = $meeting->title;
        if ($meeting->documentation_path) {
            Storage::disk('local')->delete($meeting->documentation_path);
        }
        $meeting->delete();

        ActivityLog::record('meeting.delete', "Menghapus jadwal Sangkep \"{$title}\".");

        return redirect()->route('admin.meetings.index')->with('success', 'Jadwal Sangkep berhasil dihapus.');
    }

    public function updateMinutes(Request $request, Meeting $meeting): RedirectResponse
    {
        $validated = $request->validate([
            'minutes_summary' => ['nullable', 'string', 'max:5000'],
            'minutes_points' => ['nullable', 'string', 'max:5000'],
            'minutes_conclusions' => ['nullable', 'string', 'max:5000'],
            'documentation' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
            'mark_completed' => ['boolean'],
        ]);

        $data = [
            'minutes_summary' => $validated['minutes_summary'] ?? null,
            'minutes_points' => $validated['minutes_points'] ?? null,
            'minutes_conclusions' => $validated['minutes_conclusions'] ?? null,
        ];

        if ($request->hasFile('documentation')) {
            if ($meeting->documentation_path) {
                Storage::disk('local')->delete($meeting->documentation_path);
            }
            $data['documentation_path'] = $request->file('documentation')->store('meetings/docs', 'local');
        }

        if ($request->boolean('mark_completed')) {
            $data['status'] = Meeting::STATUS_COMPLETED;
        }

        $meeting->update($data);

        ActivityLog::record('meeting.minutes', "Mencatat notulensi dan dokumentasi untuk \"{$meeting->title}\".");

        return back()->with('success', 'Notulensi & dokumentasi Sangkep berhasil disimpan.');
    }

    public function agendas(Meeting $meeting): View
    {
        $meeting->load(['agendas.aspiration']);
        $availableAspirations = Aspiration::whereIn('status', [
            Aspiration::STATUS_ACCEPTED,
            Aspiration::STATUS_SCHEDULED,
        ])->orderByDesc('created_at')->get();

        return view('admin.meetings.agendas', compact('meeting', 'availableAspirations'));
    }

    public function storeAgenda(Request $request, Meeting $meeting): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'aspiration_id' => ['nullable', 'exists:aspirations,id'],
        ]);

        DB::transaction(function () use ($meeting, $validated) {
            $maxOrder = $meeting->agendas()->max('sort_order') ?? 0;

            MeetingAgenda::create([
                'meeting_id' => $meeting->id,
                'aspiration_id' => $validated['aspiration_id'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'sort_order' => $maxOrder + 1,
            ]);

            if (! empty($validated['aspiration_id'])) {
                Aspiration::where('id', $validated['aspiration_id'])->update([
                    'meeting_id' => $meeting->id,
                    'status' => Aspiration::STATUS_SCHEDULED,
                ]);
            }
        });

        return back()->with('success', 'Item agenda berhasil ditambahkan.');
    }

    public function updateAgenda(Request $request, Meeting $meeting, MeetingAgenda $agenda): RedirectResponse
    {
        abort_unless($agenda->meeting_id === $meeting->id, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $agenda->update($validated);

        return back()->with('success', 'Item agenda berhasil diperbarui.');
    }

    public function reorderAgenda(Request $request, Meeting $meeting, MeetingAgenda $agenda): RedirectResponse
    {
        abort_unless($agenda->meeting_id === $meeting->id, 404);

        $direction = $request->string('direction')->value();
        $agendas = $meeting->agendas()->orderBy('sort_order')->orderBy('id')->get()->values();
        $currentIndex = $agendas->search(fn ($item) => $item->id === $agenda->id);

        if ($currentIndex !== false) {
            $swapIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;
            if (isset($agendas[$swapIndex])) {
                DB::transaction(function () use ($agendas, $currentIndex, $swapIndex) {
                    $temp = $agendas[$currentIndex];
                    $agendas[$currentIndex] = $agendas[$swapIndex];
                    $agendas[$swapIndex] = $temp;

                    foreach ($agendas as $index => $item) {
                        $item->update(['sort_order' => $index + 1]);
                    }
                });
            }
        }

        return back()->with('success', 'Urutan agenda diperbarui.');
    }

    public function destroyAgenda(Meeting $meeting, MeetingAgenda $agenda): RedirectResponse
    {
        abort_unless($agenda->meeting_id === $meeting->id, 404);
        $agenda->delete();

        return back()->with('success', 'Item agenda berhasil dihapus.');
    }
}
