<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_visitor(): void
    {
        $admin = User::factory()->admin()->create();
        $officer = User::factory()->officer()->create();

        $response = $this->actingAs($admin)->post(route('admin.visitors.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'phone' => '08012345678',
            'first_visit_date' => now()->toDateString(),
            'assigned_officer_id' => $officer->id,
        ]);

        $this->assertDatabaseHas('visitors', ['first_name' => 'Jane', 'last_name' => 'Doe']);
        $visitor = Visitor::first();
        $response->assertRedirect(route('admin.visitors.show', $visitor));
    }

    public function test_admin_can_bulk_assign_visitors(): void
    {
        $admin = User::factory()->admin()->create();
        $officer = User::factory()->officer()->create();
        $visitors = Visitor::factory()->count(3)->create();

        $this->actingAs($admin)->post(route('admin.visitors.bulk-assign'), [
            'visitor_ids' => $visitors->pluck('id')->all(),
            'officer_id' => $officer->id,
        ]);

        foreach ($visitors as $visitor) {
            $this->assertDatabaseHas('visitors', ['id' => $visitor->id, 'assigned_officer_id' => $officer->id]);
        }
    }

    public function test_officer_cannot_access_admin_routes(): void
    {
        $officer = User::factory()->officer()->create();

        $response = $this->actingAs($officer)->get(route('admin.visitors.index'));

        $response->assertForbidden();
    }
}
