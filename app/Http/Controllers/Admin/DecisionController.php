<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionItem;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Decision;
use App\Models\Meeting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DecisionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Decision::with(['meeting', 'responsiblePerson', 'actionItems']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($visibility = $request->string('visibility')->trim()->value()) {
            $query->where('visibility', $visibility);
        }

        if ($meetingId = $request->integer('meeting_id')) {
            $query->where('meeting_id', $meetingId);
        }

        $decisions = $query->latest('decision_date')->paginate(10)->withQueryString();
        $meetings = Meeting::orderByDesc('meeting_date')->get();

        return view('admin.decisions.index', compact('decisions', 'meetings'));
    }

    public function create(Request $request): View
    {
        $meetings = Meeting::orderByDesc('meeting_date')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();
        $selectedMeetingId = $request->integer('meeting_id');

        return view('admin.decisions.create', compact('meetings', 'users', 'selectedMeetingId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'meeting_id' => ['required', 'exists:meetings,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:4000'],
            'decision_date' => ['required', 'date'],
            'visibility' => ['required', Rule::in([Decision::VISIBILITY_PUBLISHED, Decision::VISIBILITY_INTERNAL])],
            'responsible_person_id' => ['nullable', 'exists:users,id'],
            'target_date' => ['nullable', 'date'],
            'action_items' => ['nullable', 'array'],
            'action_items.*.title' => ['required_with:action_items', 'string', 'max:255'],
            'action_items.*.assigned_to' => ['nullable', 'exists:users,id'],
            'action_items.*.due_date' => ['nullable', 'date'],
        ], [
            'meeting_id.required' => 'Sangkep terkait wajib dipilih.',
            'title.required' => 'Judul keputusan wajib diisi.',
            'description.required' => 'Uraian keputusan wajib diisi.',
            'decision_date.required' => 'Tanggal keputusan wajib diisi.',
        ]);

        $decision = DB::transaction(function () use ($validated) {
            $decision = Decision::create([
                'meeting_id' => $validated['meeting_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'decision_date' => $validated['decision_date'],
                'visibility' => $validated['visibility'],
                'responsible_person_id' => $validated['responsible_person_id'] ?? null,
                'target_date' => $validated['target_date'] ?? null,
                'created_by' => auth()->id(),
            ]);

            if (! empty($validated['action_items'])) {
                foreach ($validated['action_items'] as $item) {
                    if (empty(trim($item['title'] ?? ''))) {
                        continue;
                    }
                    $assigneeId = $item['assigned_to'] ?: ($validated['responsible_person_id'] ?? null);
                    ActionItem::create([
                        'decision_id' => $decision->id,
                        'title' => $item['title'],
                        'assigned_to' => $assigneeId,
                        'start_date' => $validated['decision_date'],
                        'due_date' => $item['due_date'] ?: ($validated['target_date'] ?? null),
                        'progress_percentage' => 0,
                        'status' => ActionItem::STATUS_NOT_STARTED,
                    ]);

                    if ($assigneeId) {
                        AppNotification::create([
                            'user_id' => $assigneeId,
                            'title' => 'Penugasan Tindak Lanjut Baru',
                            'message' => "Anda ditugaskan untuk melaksanakan: {$item['title']}.",
                            'url' => route('krama.follow-ups.index'),
                        ]);
                    }
                }
            }

            ActivityLog::record('decision.create', "Mencatat keputusan bersama \"{$decision->title}\".");

            return $decision;
        });

        return redirect()->route('admin.decisions.show', $decision)->with('success', 'Keputusan bersama berhasil disimpan.');
    }

    public function show(Decision $decision): View
    {
        $decision->load(['meeting', 'creator', 'responsiblePerson', 'actionItems.assignee', 'actionItems.progressUpdates.user']);
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('admin.decisions.show', compact('decision', 'users'));
    }

    public function edit(Decision $decision): View
    {
        $meetings = Meeting::orderByDesc('meeting_date')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('admin.decisions.edit', compact('decision', 'meetings', 'users'));
    }

    public function update(Request $request, Decision $decision): RedirectResponse
    {
        $validated = $request->validate([
            'meeting_id' => ['required', 'exists:meetings,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:4000'],
            'decision_date' => ['required', 'date'],
            'visibility' => ['required', Rule::in([Decision::VISIBILITY_PUBLISHED, Decision::VISIBILITY_INTERNAL])],
            'responsible_person_id' => ['nullable', 'exists:users,id'],
            'target_date' => ['nullable', 'date'],
        ]);

        $decision->update($validated);

        ActivityLog::record('decision.update', "Memperbarui keputusan bersama \"{$decision->title}\".");

        return redirect()->route('admin.decisions.show', $decision)->with('success', 'Keputusan bersama berhasil diperbarui.');
    }

    public function destroy(Decision $decision): RedirectResponse
    {
        $title = $decision->title;
        $decision->delete();

        ActivityLog::record('decision.delete', "Menghapus keputusan bersama \"{$title}\".");

        return redirect()->route('admin.decisions.index')->with('success', 'Keputusan bersama berhasil dihapus.');
    }
}
