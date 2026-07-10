<?php

namespace App\Services;

use App\DataTransferObjects\ReportFilter;
use App\Enums\VisitorStatus;
use App\Models\OutreachLog;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Support\Collection;

class ReportService
{
    private function visitorsQuery(ReportFilter $filter)
    {
        $query = Visitor::query()->whereBetween('first_visit_date', [$filter->from, $filter->to]);

        if ($filter->officerId) {
            $query->where('assigned_officer_id', $filter->officerId);
        }

        return $query;
    }

    private function outreachLogsQuery(ReportFilter $filter)
    {
        $query = OutreachLog::query()->whereBetween('attempt_date', [$filter->from, $filter->to]);

        if ($filter->officerId) {
            $query->where('officer_id', $filter->officerId);
        }

        return $query;
    }

    public function totalFirstTimers(ReportFilter $filter): int
    {
        return $this->visitorsQuery($filter)->where('is_first_timer', true)->count();
    }

    public function totalContacted(ReportFilter $filter): int
    {
        return $this->outreachLogsQuery($filter)
            ->whereIn('attempt_type', ['call', 'text'])
            ->where('connected', true)
            ->distinct('visitor_id')
            ->count('visitor_id');
    }

    public function totalVisited(ReportFilter $filter): int
    {
        return $this->outreachLogsQuery($filter)
            ->where('attempt_type', 'visit')
            ->where('visited', true)
            ->distinct('visitor_id')
            ->count('visitor_id');
    }

    public function completedCount(ReportFilter $filter): int
    {
        return $this->visitorsQuery($filter)->status(VisitorStatus::Completed->value)->count();
    }

    public function pendingVisitCount(ReportFilter $filter): int
    {
        return $this->visitorsQuery($filter)->status(VisitorStatus::VisitScheduled->value)->count();
    }

    public function pendingFollowUpCount(ReportFilter $filter, bool $overdueOnly = false): int
    {
        $query = $this->visitorsQuery($filter)->status(VisitorStatus::PendingFollowUp->value);

        if ($overdueOnly) {
            $query->where('updated_at', '<', now()->subDays(3));
        }

        return $query->count();
    }

    public function fotaInterestCount(ReportFilter $filter): int
    {
        return $this->visitorsQuery($filter)->where('fota_interest', true)->count();
    }

    public function officerBreakdown(ReportFilter $filter): Collection
    {
        return User::where('role', 'officer')
            ->orderBy('name')
            ->get()
            ->map(function (User $officer) use ($filter) {
                $assigned = (clone $this->visitorsQuery($filter))->where('assigned_officer_id', $officer->id)->count();
                $completed = (clone $this->visitorsQuery($filter))
                    ->where('assigned_officer_id', $officer->id)
                    ->status(VisitorStatus::Completed->value)
                    ->count();
                $pending = (clone $this->visitorsQuery($filter))
                    ->where('assigned_officer_id', $officer->id)
                    ->status(VisitorStatus::PendingFollowUp->value)
                    ->count();

                return [
                    'officer' => $officer->name,
                    'assigned' => $assigned,
                    'completed' => $completed,
                    'pending' => $pending,
                ];
            });
    }

    public function weeklyTrend(ReportFilter $filter): array
    {
        $weeks = [];
        $cursor = $filter->from->copy()->startOfWeek();

        while ($cursor->lte($filter->to)) {
            $weekEnd = $cursor->copy()->endOfWeek();

            $count = Visitor::whereBetween('first_visit_date', [$cursor, $weekEnd])->count();

            $weeks[] = ['label' => $cursor->format('M j'), 'count' => $count];
            $cursor->addWeek();
        }

        return $weeks;
    }

    public function completionRateTrend(ReportFilter $filter): array
    {
        $weeks = [];
        $cursor = $filter->from->copy()->startOfWeek();

        while ($cursor->lte($filter->to)) {
            $weekEnd = $cursor->copy()->endOfWeek();

            $total = Visitor::whereBetween('first_visit_date', [$cursor, $weekEnd])->count();
            $completed = Visitor::whereBetween('first_visit_date', [$cursor, $weekEnd])
                ->status(VisitorStatus::Completed->value)
                ->count();

            $weeks[] = [
                'label' => $cursor->format('M j'),
                'rate' => $total > 0 ? round(($completed / $total) * 100) : 0,
            ];
            $cursor->addWeek();
        }

        return $weeks;
    }

    public function kpis(ReportFilter $filter): array
    {
        return [
            'total_first_timers' => $this->totalFirstTimers($filter),
            'total_contacted' => $this->totalContacted($filter),
            'total_visited' => $this->totalVisited($filter),
            'completed' => $this->completedCount($filter),
            'pending_visit' => $this->pendingVisitCount($filter),
            'pending_follow_up' => $this->pendingFollowUpCount($filter),
            'pending_follow_up_overdue' => $this->pendingFollowUpCount($filter, overdueOnly: true),
            'fota_interest' => $this->fotaInterestCount($filter),
        ];
    }
}
