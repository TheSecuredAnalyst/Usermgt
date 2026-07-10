<?php

namespace Tests\Feature\Officer;

use App\Enums\VisitorStatus;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutreachLoggingTest extends TestCase
{
    use RefreshDatabase;

    public function test_officer_can_log_outreach_for_own_visitor_and_status_updates(): void
    {
        $officer = User::factory()->officer()->create();
        $visitor = Visitor::factory()->create(['assigned_officer_id' => $officer->id]);

        $response = $this->actingAs($officer)->post(route('officer.outreach.store', $visitor), [
            'attempt_type' => 'call',
            'attempt_date' => now()->toDateTimeString(),
            'connected' => true,
        ]);

        $response->assertRedirect();
        $this->assertSame(VisitorStatus::Contacted, $visitor->fresh()->current_status);
    }

    public function test_officer_cannot_log_outreach_for_someone_elses_visitor(): void
    {
        $officer = User::factory()->officer()->create();
        $otherOfficer = User::factory()->officer()->create();
        $visitor = Visitor::factory()->create(['assigned_officer_id' => $otherOfficer->id]);

        $response = $this->actingAs($officer)->post(route('officer.outreach.store', $visitor), [
            'attempt_type' => 'call',
            'attempt_date' => now()->toDateTimeString(),
            'connected' => true,
        ]);

        $response->assertForbidden();
    }
}
