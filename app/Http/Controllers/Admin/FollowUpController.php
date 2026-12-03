<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionItem;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Decision;
use App\Models\ProgressUpdate;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActionItem::with(['decision', 'assignee', 'progressUpdates']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('decision', fn ($dq) => $dq->where('title', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->string('status')->trim()->value()) {
            if ($status === 'overdue') {
                $query->where('status', '!=', ActionItem::STATUS_COMPLETED)
                    ->whereNotNull('due_date')
                    ->whereDate('due_date', '<', now()->toDateString());
            } else {
                $query->where('status', $status);
            }
        }

        if ($assignedTo = $request->integer('assigned_to')) {
            $query->where('assigned_to', $assignedTo);
        }

        if ($dueDate = $request->string('due_date')->trim()->value()) {
            $query->whereDate('due_date', '<=', $dueDate);
        }

        $actionItems = $query->orderBy('due_date')->paginate(12)->withQueryString();
        $users = User::where('is_active', true)->orderBy('name')->get();
        $decisions = Decision::orderByDesc('decision_date')->get();

        return view('admin.follow-ups.index', compact('actionItems', 'users', 'decisions'));
    }

    public function show(ActionItem $actionItem): View
    {
        $actionItem->load(['decision.meeting', 'assignee', 'progressUpdates.user']);
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('admin.follow-ups.show', compact('actionItem', 'users'));
    }

    public function storeActionItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'decision_id' => ['required', 'exists:decisions,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
        ], [
            'decision_id.required' => 'Keputusan terkait wajib dipilih.',
            'title.required' => 'Judul rencana tindak lanjut wajib diisi.',
        ]);

        $item = ActionItem::create($validated + [
            'progress_percentage' => 0,
            'status' => ActionItem::STATUS_NOT_STARTED,
        ]);

        if ($item->assigned_to) {
            AppNotification::create([
                'user_id' => $item->assigned_to,
                'title' => 'Penugasan Tindak Lanjut Baru',
                'message' => "Anda ditunjuk sebagai penanggung jawab: {$item->title}.",
                'url' => route('krama.follow-ups.show', $item),
            ]);
        }

        ActivityLog::record('action_item.create', "Menambahkan tindak lanjut \"{$item->title}\".");

        return back()->with('success', 'Item tindak lanjut berhasil ditambahkan.');
    }

    public function updateActionItem(Request $request, ActionItem $actionItem): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(array_keys(ActionItem::statusLabels()))],
        ]);

        $actionItem->update($validated);

        return back()->with('success', 'Detail tindak lanjut berhasil diperbarui.');
    }

    public function storeProgress(Request $request, ActionItem $actionItem): RedirectResponse
    {
        $validated = $request->validate([
            'progress_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'update_date' => ['required', 'date'],
            'status' => ['nullable', Rule::in(array_keys(ActionItem::statusLabels()))],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ], [
            'progress_percentage.required' => 'Persentase progres wajib diisi.',
            'description.required' => 'Catatan perkembangan wajib diisi.',
            'update_date.required' => 'Tanggal pembaruan wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $actionItem, $validated) {
            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('progress-updates', 'local');
            }

            ProgressUpdate::create([
                'action_item_id' => $actionItem->id,
                'user_id' => auth()->id(),
                'progress_percentage' => $validated['progress_percentage'],
                'description' => $validated['description'],
                'update_date' => $validated['update_date'],
                'attachment_path' => $attachmentPath,
            ]);

            $pct = (int) $validated['progress_percentage'];
            $newStatus = $validated['status'] ?? match (true) {
                $pct >= 100 => ActionItem::STATUS_COMPLETED,
                $pct > 0 => ActionItem::STATUS_IN_PROGRESS,
                default => ActionItem::STATUS_NOT_STARTED,
            };

            $actionItem->update([
                'progress_percentage' => $pct,
                'status' => $newStatus,
            ]);

            ActivityLog::record('progress.update', "Memperbarui progres \"{$actionItem->title}\" menjadi {$pct}%.");
        });

        return back()->with('success', 'Riwayat progres tindak lanjut berhasil dicatat.');
    }
}
