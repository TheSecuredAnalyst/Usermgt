<?php

namespace Tests\Feature\Reporting;

use App\DataTransferObjects\ReportFilter;
use App\Models\User;
use App\Models\Visitor;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_kpis_match_hand_counted_fixtures(): void
    {
        $officerA = User::factory()->officer()->create();
        $officerB = User::factory()->officer()->create();

        $filter = new ReportFilter(now()->startOfMonth(), now()->endOfMonth());
        $withinRangeDate = now()->startOfMonth()->addDays(2);

        // 3 first-timers assigned to officer A within range
        $visitorsA = Visitor::factory()->count(3)->create([
            'assigned_officer_id' => $officerA->id,
            'first_visit_date' => $withinRangeDate,
            'is_first_timer' => true,
        ]);

        // 2 first-timers assigned to officer B within range
        $visitorsB = Visitor::factory()->count(2)->create([
            'assigned_officer_id' => $officerB->id,
            'first_visit_date' => $withinRangeDate,
            'is_first_timer' => true,
        ]);

        // 1 visitor outside the date range entirely (should not be counted)
        Visitor::factory()->create([
            'assigned_officer_id' => $officerA->id,
            'first_visit_date' => now()->subYear(),
        ]);

        // Contact + visit for one of officer A's visitors -> Completed
        $completedVisitor = $visitorsA->first();
        $completedVisitor->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => $withinRangeDate,
            'connected' => true,
        ]);
        $completedVisitor->outreachLogs()->create([
            'attempt_type' => 'visit',
            'attempt_date' => $withinRangeDate,
            'visited' => true,
        ]);

        // Another of officer A's visitors is just contacted
        $visitorsA->get(1)->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => $withinRangeDate,
            'connected' => true,
        ]);

        $reports = app(ReportService::class);

        $this->assertSame(5, $reports->totalFirstTimers($filter));
        $this->assertSame(2, $reports->totalContacted($filter));
        $this->assertSame(1, $reports->totalVisited($filter));
        $this->assertSame(1, $reports->completedCount($filter));

        $officerFilter = new ReportFilter($filter->from, $filter->to, $officerA->id);
        $this->assertSame(3, $reports->totalFirstTimers($officerFilter));

        $breakdown = $reports->officerBreakdown($filter);
        $rowA = $breakdown->firstWhere('officer', $officerA->name);
        $this->assertSame(3, $rowA['assigned']);
        $this->assertSame(1, $rowA['completed']);
    }
}
