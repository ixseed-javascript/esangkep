<?php

namespace App\Http\Controllers\Krama;

use App\Http\Controllers\Controller;
use App\Models\ActionItem;
use App\Models\ActivityLog;
use App\Models\Decision;
use App\Models\ProgressUpdate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = ActionItem::with(['decision', 'assignee', 'progressUpdates'])
            ->where(function ($q) use ($user) {
                $q->where('assigned_to', $user->id)
                    ->orWhereHas('decision', fn ($dq) => $dq->where('visibility', Decision::VISIBILITY_PUBLISHED));
            });

        if ($request->boolean('mine')) {
            $query->where('assigned_to', $user->id);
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

        $actionItems = $query->orderBy('due_date')->paginate(12)->withQueryString();

        return view('krama.follow-ups.index', compact('actionItems'));
    }

    public function show(ActionItem $actionItem): View
    {
        Gate::authorize('view', $actionItem);

        $actionItem->load(['decision.meeting', 'assignee', 'progressUpdates.user']);
        $canUpdateProgress = Gate::allows('updateProgress', $actionItem);

        return view('krama.follow-ups.show', compact('actionItem', 'canUpdateProgress'));
    }

    public function storeProgress(Request $request, ActionItem $actionItem): RedirectResponse
    {
        Gate::authorize('updateProgress', $actionItem);

        $validated = $request->validate([
            'progress_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'update_date' => ['required', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ], [
            'progress_percentage.required' => 'Persentase progres wajib diisi.',
            'description.required' => 'Deskripsi perkembangan wajib diisi.',
            'update_date.required' => 'Tanggal pembaruan wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $actionItem, $validated) {
            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('progress-updates', 'local');
            }

            ProgressUpdate::create([
                'action_item_id' => $actionItem->id,
                'user_id' => $request->user()->id,
                'progress_percentage' => $validated['progress_percentage'],
                'description' => $validated['description'],
                'update_date' => $validated['update_date'],
                'attachment_path' => $attachmentPath,
            ]);

            $pct = (int) $validated['progress_percentage'];
            $newStatus = match (true) {
                $pct >= 100 => ActionItem::STATUS_COMPLETED,
                $pct > 0 => ActionItem::STATUS_IN_PROGRESS,
                default => ActionItem::STATUS_NOT_STARTED,
            };

            $actionItem->update([
                'progress_percentage' => $pct,
                'status' => $newStatus,
            ]);

            ActivityLog::record('progress.update', "Krama memperbarui progres \"{$actionItem->title}\" menjadi {$pct}%.");
        });

        return back()->with('success', 'Laporan perkembangan berhasil disimpan.');
    }
}
