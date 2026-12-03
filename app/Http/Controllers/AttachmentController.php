<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Meeting;
use App\Models\ProgressUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function aspiration(Request $request, Aspiration $aspiration): StreamedResponse
    {
        Gate::authorize('view', $aspiration);

        abort_unless($aspiration->attachment_path && Storage::disk('local')->exists($aspiration->attachment_path), 404);

        return Storage::disk('local')->response($aspiration->attachment_path);
    }

    public function meeting(Request $request, Meeting $meeting): StreamedResponse
    {
        Gate::authorize('view', $meeting);

        abort_unless($meeting->documentation_path && Storage::disk('local')->exists($meeting->documentation_path), 404);

        return Storage::disk('local')->response($meeting->documentation_path);
    }

    public function progressUpdate(Request $request, ProgressUpdate $progressUpdate): StreamedResponse
    {
        $actionItem = $progressUpdate->actionItem()->with('decision')->firstOrFail();
        Gate::authorize('view', $actionItem);

        abort_unless($progressUpdate->attachment_path && Storage::disk('local')->exists($progressUpdate->attachment_path), 404);

        return Storage::disk('local')->response($progressUpdate->attachment_path);
    }
}
