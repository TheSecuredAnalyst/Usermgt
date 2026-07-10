<?php

namespace Tests\Unit;

use App\Enums\VisitorStatus;
use App\Models\User;
use App\Models\Visitor;
use App\Services\VisitorStatusEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorStatusEngineTest extends TestCase
{
    use RefreshDatabase;

    private function engine(): VisitorStatusEngine
    {
        return app(VisitorStatusEngine::class);
    }

    public function test_no_logs_yields_new_assigned(): void
    {
        $visitor = Visitor::factory()->create();

        $this->assertSame(VisitorStatus::NewAssigned, $this->engine()->recompute($visitor));
    }

    public function test_contacted_and_visited_yields_completed(): void
    {
        $visitor = Visitor::factory()->create();

        $visitor->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => now(),
            'connected' => true,
        ]);

        $visitor->outreachLogs()->create([
            'attempt_type' => 'visit',
            'attempt_date' => now(),
            'visited' => true,
        ]);

        $this->assertSame(VisitorStatus::Completed, $visitor->fresh()->current_status);
    }

    public function test_contacted_without_visit_yields_contacted(): void
    {
        $visitor = Visitor::factory()->create();

        $visitor->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => now(),
            'connected' => true,
        ]);

        $this->assertSame(VisitorStatus::Contacted, $visitor->fresh()->current_status);
    }

    public function test_visited_without_prior_contact_still_not_completed_incorrectly(): void
    {
        $visitor = Visitor::factory()->create();

        $visitor->outreachLogs()->create([
            'attempt_type' => 'visit',
            'attempt_date' => now(),
            'visited' => true,
        ]);

        $status = $visitor->fresh()->current_status;

        $this->assertSame(VisitorStatus::Visited, $status);
        $this->assertNotSame(VisitorStatus::Completed, $status);
    }

    public function test_unsuccessful_call_and_unsuccessful_visit_do_not_yield_completed(): void
    {
        $visitor = Visitor::factory()->create();

        // Attempted but did not connect.
        $visitor->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => now(),
            'connected' => false,
        ]);

        // Attempted but the officer did not actually visit (e.g. nobody home).
        $visitor->outreachLogs()->create([
            'attempt_type' => 'visit',
            'attempt_date' => now(),
            'visited' => false,
        ]);

        $status = $visitor->fresh()->current_status;

        $this->assertNotSame(VisitorStatus::Completed, $status);
        $this->assertNotSame(VisitorStatus::Contacted, $status);
        $this->assertNotSame(VisitorStatus::Visited, $status);
    }

    public function test_not_interested_flag_overrides_everything_else(): void
    {
        $visitor = Visitor::factory()->create();

        $visitor->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => now(),
            'connected' => true,
        ]);

        $visitor->outreachLogs()->create([
            'attempt_type' => 'visit',
            'attempt_date' => now(),
            'visited' => true,
            'not_interested' => true,
        ]);

        $this->assertSame(VisitorStatus::NotInterested, $visitor->fresh()->current_status);
    }

    public function test_scheduled_future_visit_yields_visit_scheduled(): void
    {
        $visitor = Visitor::factory()->create();

        $visitor->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => now(),
            'connected' => true,
            'visit_scheduled' => true,
            'scheduled_visit_date' => now()->addDays(3),
        ]);

        $this->assertSame(VisitorStatus::VisitScheduled, $visitor->fresh()->current_status);
    }

    public function test_manual_override_locks_status_against_recompute(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $visitor = Visitor::factory()->create();

        $this->engine()->forceOverride($visitor, VisitorStatus::PendingFollowUp, $admin);

        $visitor->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => now(),
            'connected' => true,
        ]);

        $visitor->refresh();
        $this->assertSame(VisitorStatus::PendingFollowUp, $visitor->current_status);
        $this->assertTrue($visitor->status_locked_by_officer);

        $this->engine()->releaseOverride($visitor);

        $this->assertSame(VisitorStatus::Contacted, $visitor->fresh()->current_status);
        $this->assertFalse($visitor->fresh()->status_locked_by_officer);
    }

    public function test_pending_follow_up_when_never_connected_but_follow_up_date_set(): void
    {
        $visitor = Visitor::factory()->create();

        $visitor->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => now(),
            'connected' => false,
            'sms_sent' => true,
            'next_follow_up_date' => now()->addDay(),
        ]);

        $this->assertSame(VisitorStatus::PendingFollowUp, $visitor->fresh()->current_status);
    }
}
