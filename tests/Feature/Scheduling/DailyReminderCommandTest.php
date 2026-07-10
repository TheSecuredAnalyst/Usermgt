<?php

namespace Tests\Feature\Scheduling;

use App\Mail\DailyReminderMail;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DailyReminderCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_due_today_produce_one_queued_mail_per_officer(): void
    {
        Mail::fake();

        $officer = User::factory()->officer()->create();

        $visitorA = Visitor::factory()->create(['assigned_officer_id' => $officer->id]);
        $visitorA->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => now()->subDay(),
            'connected' => false,
            'next_follow_up_date' => today(),
        ]);

        $visitorB = Visitor::factory()->create(['assigned_officer_id' => $officer->id]);
        $visitorB->outreachLogs()->create([
            'attempt_type' => 'call',
            'attempt_date' => now()->subDay(),
            'connected' => true,
            'visit_scheduled' => true,
            'scheduled_visit_date' => today()->addHours(2),
        ]);

        // A visitor with no activity due today should not be included.
        Visitor::factory()->create(['assigned_officer_id' => $officer->id]);

        $this->artisan('visitation:send-daily-reminders')->assertExitCode(0);

        Mail::assertQueued(DailyReminderMail::class, 1);
        Mail::assertQueued(DailyReminderMail::class, fn ($mail) => $mail->visitorsDueToday->count() === 2);
    }
}
