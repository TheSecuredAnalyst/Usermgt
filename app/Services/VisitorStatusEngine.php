<?php

namespace App\Services;

use App\Enums\VisitorStatus;
use App\Models\User;
use App\Models\Visitor;

class VisitorStatusEngine
{
    public function __construct(private AuditService $audit) {}

    /**
     * Recompute a visitor's current_status from scratch based on their full
     * outreach-log history. No-ops while status_locked_by_officer is true.
     */
    public function recompute(Visitor $visitor): VisitorStatus
    {
        if ($visitor->status_locked_by_officer) {
            return $visitor->current_status;
        }

        $computed = $this->derive($visitor);

        if ($computed !== $visitor->current_status) {
            $old = $visitor->current_status;
            $visitor->update(['current_status' => $computed]);
            $this->audit->log($visitor, 'current_status', $old->value, $computed->value, null, 'Auto-computed by status engine');
        }

        return $computed;
    }

    public function forceOverride(Visitor $visitor, VisitorStatus $status, User $actor): void
    {
        $old = $visitor->current_status;
        $visitor->update([
            'current_status' => $status,
            'status_locked_by_officer' => true,
        ]);
        $this->audit->log($visitor, 'current_status', $old->value, $status->value, $actor, 'Manual override');
    }

    public function releaseOverride(Visitor $visitor): void
    {
        $visitor->update(['status_locked_by_officer' => false]);
        $this->recompute($visitor->fresh());
    }

    private function derive(Visitor $visitor): VisitorStatus
    {
        $logs = $visitor->outreachLogs()->get();

        if ($logs->isEmpty()) {
            return VisitorStatus::NewAssigned;
        }

        if ($logs->contains('not_interested', true)) {
            return VisitorStatus::NotInterested;
        }

        $contacted = $logs->contains('connected', true);
        $visited = $logs->where('attempt_type', 'visit')->contains('visited', true);

        if ($contacted && $visited) {
            return VisitorStatus::Completed;
        }

        if ($visited) {
            return VisitorStatus::Visited;
        }

        $hasUpcomingScheduledVisit = $logs->contains(
            fn ($log) => $log->scheduled_visit_date !== null && ! $log->scheduled_visit_date->isPast()
        );

        if ($hasUpcomingScheduledVisit) {
            return VisitorStatus::VisitScheduled;
        }

        if ($contacted) {
            return VisitorStatus::Contacted;
        }

        if ($logs->contains(fn ($log) => $log->next_follow_up_date !== null)) {
            return VisitorStatus::PendingFollowUp;
        }

        return VisitorStatus::NewAssigned;
    }
}
