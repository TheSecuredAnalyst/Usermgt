<?php

namespace App\Console\Commands;

use App\Mail\EscalationMail;
use App\Models\Visitor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class EscalatePendingVisitors extends Command
{
    protected $signature = 'visitation:escalate-pending-visitors';

    protected $description = 'Email admins about visitors stuck in Pending Follow-up for more than 3 days';

    public function handle(): int
    {
        $visitors = Visitor::overdueFollowUp()
            ->where(function ($query) {
                $query->whereNull('last_escalated_at')
                    ->orWhere('last_escalated_at', '<', today());
            })
            ->get();

        $officeEmails = config('visitation.office_emails');

        foreach ($visitors as $visitor) {
            if (! empty($officeEmails)) {
                Mail::to($officeEmails)->queue(new EscalationMail($visitor));
            }

            $visitor->update(['last_escalated_at' => now()]);
        }

        $this->info("Escalated {$visitors->count()} overdue visitor(s).");

        return self::SUCCESS;
    }
}
