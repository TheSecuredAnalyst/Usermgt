<?php

namespace Tests\Feature\Scheduling;

use App\Enums\VisitorStatus;
use App\Mail\EscalationMail;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EscalationCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_pending_over_three_days_triggers_escalation_mail(): void
    {
        Mail::fake();
        Config::set('visitation.office_emails', ['office@fota.church']);

        $visitor = Visitor::factory()->create(['current_status' => VisitorStatus::PendingFollowUp]);
        $visitor->timestamps = false;
        $visitor->updated_at = now()->subDays(5);
        $visitor->save();

        $this->artisan('visitation:escalate-pending-visitors')->assertExitCode(0);

        Mail::assertQueued(EscalationMail::class, fn ($mail) => $mail->visitor->is($visitor));
    }

    public function test_visitor_pending_under_three_days_does_not_trigger_escalation(): void
    {
        Mail::fake();
        Config::set('visitation.office_emails', ['office@fota.church']);

        $visitor = Visitor::factory()->create(['current_status' => VisitorStatus::PendingFollowUp]);
        $visitor->timestamps = false;
        $visitor->updated_at = now()->subDay();
        $visitor->save();

        $this->artisan('visitation:escalate-pending-visitors')->assertExitCode(0);

        Mail::assertNotQueued(EscalationMail::class);
    }
}
