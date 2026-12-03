<?php

namespace App\Http\Controllers\Krama;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Aspiration;
use App\Models\AspirationCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AspirationController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->user()->aspirations()->with(['category', 'meeting']);

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        if ($search = $request->string('search')->trim()->value()) {
            $query->where('title', 'like', "%{$search}%");
        }

        $aspirations = $query->latest()->paginate(10)->withQueryString();

        return view('krama.aspirations.index', compact('aspirations'));
    }

    public function create(): View
    {
        $categories = AspirationCategory::orderBy('name')->get();

        return view('krama.aspirations.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:aspiration_categories,id'],
            'description' => ['required', 'string', 'max:4000'],
            'visibility' => ['required', Rule::in([Aspiration::VISIBILITY_PUBLIC, Aspiration::VISIBILITY_PRIVATE])],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ], [
            'title.required' => 'Judul aspirasi wajib diisi.',
            'category_id.required' => 'Kategori aspirasi wajib dipilih.',
            'description.required' => 'Uraian aspirasi wajib diisi.',
            'attachment.mimes' => 'Lampiran harus berupa file PDF, JPG, PNG, DOC, atau DOCX.',
            'attachment.max' => 'Ukuran lampiran maksimal 5 MB.',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('aspirations', 'local');
        }

        $aspiration = Aspiration::create([
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'visibility' => $validated['visibility'],
            'attachment_path' => $attachmentPath,
            'status' => Aspiration::STATUS_SUBMITTED,
        ]);

        // Notify admins
        User::where('role', User::ROLE_ADMIN)->where('is_active', true)->each(function ($admin) use ($request, $aspiration) {
            AppNotification::create([
                'user_id' => $admin->id,
                'title' => 'Aspirasi Baru Masuk',
                'message' => "{$request->user()->name} mengajukan aspirasi: {$aspiration->title}",
                'url' => route('admin.aspirations.show', $aspiration),
            ]);
        });

        ActivityLog::record('aspiration.create', "Mengajukan aspirasi \"{$aspiration->title}\".");

        return redirect()->route('krama.aspirations.show', $aspiration)
            ->with('success', 'Aspirasi Anda berhasil dikirim dan menunggu peninjauan Pengurus Banjar.');
    }

    public function show(Aspiration $aspiration): View
    {
        Gate::authorize('view', $aspiration);

        $aspiration->load(['category', 'meeting', 'reviewer', 'user']);

        return view('krama.aspirations.show', compact('aspiration'));
    }

    public function edit(Aspiration $aspiration): View
    {
        Gate::authorize('update', $aspiration);

        $categories = AspirationCategory::orderBy('name')->get();

        return view('krama.aspirations.edit', compact('aspiration', 'categories'));
    }

    public function update(Request $request, Aspiration $aspiration): RedirectResponse
    {
        Gate::authorize('update', $aspiration);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:aspiration_categories,id'],
            'description' => ['required', 'string', 'max:4000'],
            'visibility' => ['required', Rule::in([Aspiration::VISIBILITY_PUBLIC, Aspiration::VISIBILITY_PRIVATE])],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ]);

        $data = [
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'visibility' => $validated['visibility'],
        ];

        if ($request->hasFile('attachment')) {
            if ($aspiration->attachment_path) {
                Storage::disk('local')->delete($aspiration->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('aspirations', 'local');
        }

        $aspiration->update($data);

        return redirect()->route('krama.aspirations.show', $aspiration)->with('success', 'Aspirasi berhasil diperbarui.');
    }

    public function destroy(Aspiration $aspiration): RedirectResponse
    {
        Gate::authorize('delete', $aspiration);

        if ($aspiration->attachment_path) {
            Storage::disk('local')->delete($aspiration->attachment_path);
        }

        $aspiration->delete();

        return redirect()->route('krama.aspirations.index')->with('success', 'Aspirasi berhasil dihapus.');
    }
}
