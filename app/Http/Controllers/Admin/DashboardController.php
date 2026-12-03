<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionItem;
use App\Models\Aspiration;
use App\Models\Decision;
use App\Models\Meeting;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMembers = User::where('role', User::ROLE_KRAMA)->count();
        $totalAspirations = Aspiration::count();
        $pendingAspirations = Aspiration::whereIn('status', [
            Aspiration::STATUS_SUBMITTED,
            Aspiration::STATUS_UNDER_REVIEW,
        ])->count();
        $upcomingMeetings = Meeting::where('status', Meeting::STATUS_UPCOMING)->count();
        $totalDecisions = Decision::count();

        $decisionsInProgress = Decision::whereHas('actionItems', function ($query) {
            $query->where('status', '!=', ActionItem::STATUS_COMPLETED);
        })->count();

        $recentAspirations = Aspiration::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingMeetingsList = Meeting::where('status', Meeting::STATUS_UPCOMING)
            ->orderBy('meeting_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        $decisionProgressList = Decision::with(['responsiblePerson', 'actionItems'])
            ->latest('decision_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'totalAspirations',
            'pendingAspirations',
            'upcomingMeetings',
            'totalDecisions',
            'decisionsInProgress',
            'recentAspirations',
            'upcomingMeetingsList',
            'decisionProgressList'
        ));
    }
}
