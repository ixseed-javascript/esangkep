<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Aspiration;
use App\Models\AspirationCategory;
use App\Models\Meeting;
use App\Models\MeetingAgenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AspirationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Aspiration::with(['user', 'category', 'meeting']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        if ($date = $request->string('date')->trim()->value()) {
            $query->whereDate('created_at', $date);
        }

        $aspirations = $query->latest()->paginate(12)->withQueryString();
        $categories = AspirationCategory::orderBy('name')->get();

        return view('admin.aspirations.index', compact('aspirations', 'categories'));
    }

    public function show(Aspiration $aspiration): View
    {
        $aspiration->load(['user', 'category', 'meeting', 'reviewer']);
        $meetings = Meeting::where('status', '!=', Meeting::STATUS_CANCELLED)
            ->orderByDesc('meeting_date')
            ->get();

        return view('admin.aspirations.show', compact('aspiration', 'meetings'));
    }

    public function review(Request $request, Aspiration $aspiration): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Aspiration::statusLabels()))],
            'admin_feedback' => ['nullable', 'string', 'max:2000'],
            'meeting_id' => ['nullable', 'exists:meetings,id'],
            'add_to_agenda' => ['boolean'],
        ], [
            'status.required' => 'Status aspirasi wajib dipilih.',
        ]);

        if (! $aspiration->canTransitionTo($validated['status'])) {
            return back()->with('error', "Perubahan status dari '{$aspiration->statusLabel()}' ke status tersebut tidak diizinkan.");
        }

        if ($validated['status'] === Aspiration::STATUS_SCHEDULED && empty($validated['meeting_id'])) {
            return back()->withErrors(['meeting_id' => 'Pilih Agenda Sangkep tujuan jika status dijadwalkan untuk sangkep.']);
        }

        DB::transaction(function () use ($request, $aspiration, $validated) {
            $aspiration->update([
                'status' => $validated['status'],
                'admin_feedback' => $validated['admin_feedback'] ?? $aspiration->admin_feedback,
                'meeting_id' => $validated['meeting_id'] ?? $aspiration->meeting_id,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            if (! empty($validated['meeting_id']) && $request->boolean('add_to_agenda')) {
                $exists = MeetingAgenda::where('meeting_id', $validated['meeting_id'])
                    ->where('aspiration_id', $aspiration->id)
                    ->exists();

                if (! $exists) {
                    $maxOrder = MeetingAgenda::where('meeting_id', $validated['meeting_id'])->max('sort_order') ?? 0;
                    MeetingAgenda::create([
                        'meeting_id' => $validated['meeting_id'],
                        'aspiration_id' => $aspiration->id,
                        'title' => 'Pembahasan Aspirasi: ' . $aspiration->title,
                        'description' => $aspiration->description,
                        'sort_order' => $maxOrder + 1,
                    ]);
                }
            }

            AppNotification::create([
                'user_id' => $aspiration->user_id,
                'title' => 'Pembaruan Status Aspirasi',
                'message' => "Aspirasi \"{$aspiration->title}\" kini berstatus: " . (Aspiration::statusLabels()[$validated['status']] ?? $validated['status']) . '.',
                'url' => route('krama.aspirations.show', $aspiration),
            ]);

            ActivityLog::record('aspiration.review', "Meninjau aspirasi \"{$aspiration->title}\" menjadi status {$validated['status']}.");
        });

        return back()->with('success', 'Tinjauan aspirasi berhasil disimpan.');
    }

    public function categories(): View
    {
        $categories = AspirationCategory::withCount('aspirations')->orderBy('name')->get();

        return view('admin.aspirations.categories', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:aspiration_categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori sudah ada.',
        ]);

        AspirationCategory::create($validated);

        return back()->with('success', 'Kategori aspirasi berhasil ditambahkan.');
    }

    public function destroyCategory(AspirationCategory $category): RedirectResponse
    {
        if ($category->aspirations()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh aspirasi.');
        }

        $category->delete();

        return back()->with('success', 'Kategori aspirasi berhasil dihapus.');
    }
}
