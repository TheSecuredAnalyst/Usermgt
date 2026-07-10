<?php

namespace Database\Seeders;

use App\Models\Visitor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Drives each seeded visitor to a target status by creating the outreach_logs
 * that would naturally cause VisitorStatusEngine to compute it — rather than
 * writing current_status directly. This is a deliberate sanity check that the
 * seed data and the engine agree on what each scenario should produce.
 */
class OutreachLogSeeder extends Seeder
{
    public function run(): void
    {
        $visitors = Visitor::orderBy('id')->get();
        $staleFollowUpCount = 0;

        foreach ($visitors as $index => $visitor) {
            $recipe = $index % 7;

            match ($recipe) {
                0 => null, // New/Assigned — no logs at all
                1 => $visitor->outreachLogs()->create([
                    'attempt_type' => 'call',
                    'attempt_date' => now()->subDays(random_int(1, 5)),
                    'connected' => true,
                    'fota_discussed' => (bool) random_int(0, 1),
                ]),
                2 => $visitor->outreachLogs()->create([
                    'attempt_type' => 'call',
                    'attempt_date' => now()->subDays(random_int(1, 3)),
                    'connected' => true,
                    'visit_scheduled' => true,
                    'scheduled_visit_date' => now()->addDays(random_int(1, 5)),
                ]),
                3 => $visitor->outreachLogs()->create([
                    'attempt_type' => 'visit',
                    'attempt_date' => now()->subDays(random_int(1, 4)),
                    'visited' => true,
                    'conversation_summary' => 'Had a warm conversation about the sermon.',
                ]),
                4 => (function () use ($visitor) {
                    $visitor->outreachLogs()->create([
                        'attempt_type' => 'call',
                        'attempt_date' => now()->subDays(6),
                        'connected' => true,
                        'fota_discussed' => true,
                    ]);
                    $visitor->outreachLogs()->create([
                        'attempt_type' => 'visit',
                        'attempt_date' => now()->subDays(2),
                        'visited' => true,
                        'conversation_summary' => 'Great follow-up visit, visitor is settling in well.',
                        'spiritual_notes' => 'Prayed together; expressed desire to join a small group.',
                    ]);
                })(),
                5 => (function () use ($visitor, &$staleFollowUpCount) {
                    $visitor->outreachLogs()->create([
                        'attempt_type' => 'call',
                        'attempt_date' => now()->subDays(4),
                        'connected' => false,
                        'sms_sent' => true,
                        'sms_content' => 'Hi, we tried reaching you — please call us back!',
                        'next_follow_up_date' => now()->addDays(2),
                    ]);

                    // Deliberately backdate the first two so they're overdue (>3 days) for the escalation job.
                    if ($staleFollowUpCount < 2) {
                        DB::table('visitors')->where('id', $visitor->id)->update([
                            'updated_at' => now()->subDays(5),
                        ]);
                        $staleFollowUpCount++;
                    }
                })(),
                6 => $visitor->outreachLogs()->create([
                    'attempt_type' => 'call',
                    'attempt_date' => now()->subDays(random_int(1, 4)),
                    'connected' => true,
                    'not_interested' => true,
                    'feedback_notes' => 'Visitor asked not to be contacted further.',
                ]),
            };
        }
    }
}
