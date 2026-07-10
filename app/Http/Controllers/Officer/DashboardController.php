<?php

namespace App\Http\Controllers\Officer;

use App\Enums\VisitorStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->assignedVisitors();

        if ($status = $request->string('status')->toString()) {
            $query->status($status);
        }

        if ($term = $request->string('search')->trim()->toString()) {
            $query->search($term);
        }

        $visitors = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        $kpis = [
            'assigned' => $request->user()->assignedVisitors()->count(),
            'completed' => $request->user()->assignedVisitors()->status(VisitorStatus::Completed->value)->count(),
            'pending_follow_up' => $request->user()->assignedVisitors()->status(VisitorStatus::PendingFollowUp->value)->count(),
            'visit_scheduled' => $request->user()->assignedVisitors()->status(VisitorStatus::VisitScheduled->value)->count(),
        ];

        return view('officer.dashboard', compact('visitors', 'kpis'));
    }
}
