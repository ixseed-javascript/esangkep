<?php

namespace App\Http\Controllers\Krama;

use App\Http\Controllers\Controller;
use App\Models\Decision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DecisionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Decision::with(['meeting', 'responsiblePerson', 'actionItems'])
            ->where('visibility', Decision::VISIBILITY_PUBLISHED);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where('title', 'like', "%{$search}%");
        }

        $decisions = $query->latest('decision_date')->paginate(10)->withQueryString();

        return view('krama.decisions.index', compact('decisions'));
    }

    public function show(Decision $decision): View
    {
        Gate::authorize('view', $decision);

        $decision->load(['meeting', 'responsiblePerson', 'actionItems.assignee', 'actionItems.progressUpdates.user']);

        return view('krama.decisions.show', compact('decision'));
    }
}
