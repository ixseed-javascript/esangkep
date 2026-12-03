<?php

namespace App\Http\Controllers\Krama;

use App\Http\Controllers\Controller;
use App\Models\Decision;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MeetingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Meeting::withCount('agendas')
            ->where('visibility', Meeting::VISIBILITY_PUBLISHED);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        $meetings = $query->orderByDesc('meeting_date')->paginate(10)->withQueryString();

        return view('krama.meetings.index', compact('meetings'));
    }

    public function show(Meeting $meeting): View
    {
        Gate::authorize('view', $meeting);

        $meeting->load([
            'agendas',
            'decisions' => fn ($q) => $q->where('visibility', Decision::VISIBILITY_PUBLISHED)->with('actionItems'),
        ]);

        return view('krama.meetings.show', compact('meeting'));
    }
}
