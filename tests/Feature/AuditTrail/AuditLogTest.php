<?php

namespace Tests\Feature\AuditTrail;

use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_status_override_writes_an_audit_log(): void
    {
        $admin = User::factory()->admin()->create();
        $visitor = Visitor::factory()->create();

        $this->actingAs($admin)->patch(route('admin.visitors.status', $visitor), [
            'status' => 'Not Interested/Closed',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => Visitor::class,
            'auditable_id' => $visitor->id,
            'field' => 'current_status',
            'changed_by' => $admin->id,
        ]);
    }

    public function test_bulk_reassignment_writes_an_audit_log_per_visitor(): void
    {
        $admin = User::factory()->admin()->create();
        $officer = User::factory()->officer()->create();
        $visitors = Visitor::factory()->count(2)->create();

        $this->actingAs($admin)->post(route('admin.visitors.bulk-assign'), [
            'visitor_ids' => $visitors->pluck('id')->all(),
            'officer_id' => $officer->id,
        ]);

        foreach ($visitors as $visitor) {
            $this->assertDatabaseHas('audit_logs', [
                'auditable_type' => Visitor::class,
                'auditable_id' => $visitor->id,
                'field' => 'assigned_officer_id',
                'changed_by' => $admin->id,
                'reason' => 'Bulk reassignment',
            ]);
        }
    }
}
