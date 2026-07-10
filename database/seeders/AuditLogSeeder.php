<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Visitor;
use App\Services\AuditService;
use Illuminate\Database\Seeder;

class AuditLogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $officers = User::where('role', 'officer')->get();
        $audit = app(AuditService::class);

        Visitor::inRandomOrder()->take(3)->get()->each(function (Visitor $visitor) use ($admin, $officers, $audit) {
            $previousOfficer = $officers->random();
            $audit->log(
                $visitor,
                'assigned_officer_id',
                $previousOfficer->id,
                $visitor->assigned_officer_id,
                $admin,
                'Bulk reassignment (demo data)'
            );
        });

        Visitor::inRandomOrder()->take(2)->get()->each(function (Visitor $visitor) use ($admin, $audit) {
            $audit->log(
                $visitor,
                'current_status',
                'Pending Follow-up',
                $visitor->current_status->value,
                $admin,
                'Manual override (demo data)'
            );
        });
    }
}
