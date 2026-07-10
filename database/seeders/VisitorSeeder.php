<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Visitor;
use Illuminate\Database\Seeder;

/**
 * Creates 40 visitors, spread across the last 10 weeks and cycled evenly across
 * assigned officers. Their current_status is intentionally left at the default
 * (New/Assigned) here — OutreachLogSeeder drives each one to its target status
 * by creating the matching outreach_logs and letting VisitorStatusEngine compute it,
 * which doubles as a consistency check between the seed data and the engine.
 */
class VisitorSeeder extends Seeder
{
    public function run(): void
    {
        $officerIds = User::where('role', 'officer')->pluck('id')->all();

        for ($i = 0; $i < 40; $i++) {
            Visitor::factory()->create([
                'first_visit_date' => now()->subWeeks(random_int(0, 9))->subDays(random_int(0, 6)),
                'assigned_officer_id' => $officerIds[$i % count($officerIds)],
                'created_by' => null,
            ]);
        }
    }
}
