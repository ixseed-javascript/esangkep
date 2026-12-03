<?php

namespace App\Http\Controllers\Krama;

use App\Http\Controllers\Controller;
use App\Models\ActionItem;
use App\Models\Aspiration;
use App\Models\Decision;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $myAspirationsCount = $user->aspirations()->count();
        $myPendingCount = $user->aspirations()->whereIn('status', [
            Aspiration::STATUS_SUBMITTED,
            Aspiration::STATUS_UNDER_REVIEW,
        ])->count();

        $upcomingMeetings = Meeting::where('visibility', Meeting::VISIBILITY_PUBLISHED)
            ->where('status', Meeting::STATUS_UPCOMING)
            ->orderBy('meeting_date')
            ->orderBy('start_time')
            ->take(4)
            ->get();

        $latestDecisions = Decision::with(['meeting', 'actionItems', 'responsiblePerson'])
            ->where('visibility', Decision::VISIBILITY_PUBLISHED)
            ->latest('decision_date')
            ->take(4)
            ->get();

        $myAspirations = $user->aspirations()
            ->with('category')
            ->latest()
            ->take(4)
            ->get();

        $myAssignedItems = ActionItem::with('decision')
            ->where('assigned_to', $user->id)
            ->where('status', '!=', ActionItem::STATUS_COMPLETED)
            ->orderBy('due_date')
            ->take(4)
            ->get();

        return view('krama.dashboard', compact(
            'myAspirationsCount',
            'myPendingCount',
            'upcomingMeetings',
            'latestDecisions',
            'myAspirations',
            'myAssignedItems'
        ));
    }
}
