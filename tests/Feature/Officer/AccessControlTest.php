<?php

namespace Tests\Feature\Officer;

use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_officer_dashboard_only_lists_own_visitors(): void
    {
        $officer = User::factory()->officer()->create();
        $otherOfficer = User::factory()->officer()->create();

        $mine = Visitor::factory()->create(['assigned_officer_id' => $officer->id, 'first_name' => 'Mine']);
        Visitor::factory()->create(['assigned_officer_id' => $otherOfficer->id, 'first_name' => 'NotMine']);

        $response = $this->actingAs($officer)->get(route('officer.dashboard'));

        $response->assertOk();
        $response->assertSee('Mine');
        $response->assertDontSee('NotMine');
    }

    public function test_officer_cannot_view_someone_elses_visitor(): void
    {
        $officer = User::factory()->officer()->create();
        $otherOfficer = User::factory()->officer()->create();
        $visitor = Visitor::factory()->create(['assigned_officer_id' => $otherOfficer->id]);

        $response = $this->actingAs($officer)->get(route('officer.visitors.show', $visitor));

        $response->assertForbidden();
    }

    public function test_officer_cannot_hit_admin_routes(): void
    {
        $officer = User::factory()->officer()->create();

        $response = $this->actingAs($officer)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }
}
