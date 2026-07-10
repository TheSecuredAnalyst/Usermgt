<?php

namespace App\Console\Commands;

use App\Mail\DailyReminderMail;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyReminders extends Command
{
    protected $signature = 'visitation:send-daily-reminders';

    protected $description = 'Email each officer their visitors with a visit or follow-up due today';

    public function handle(): int
    {
        $dueVisitorIds = Visitor::query()
            ->whereHas('outreachLogs', function ($query) {
                $query->whereDate('next_follow_up_date', today())
                    ->orWhereDate('scheduled_visit_date', today());
            })
            ->whereNotNull('assigned_officer_id')
            ->pluck('id');

        $visitors = Visitor::with('officer')->whereIn('id', $dueVisitorIds)->get();
        $byOfficer = $visitors->groupBy('assigned_officer_id');

        foreach ($byOfficer as $officerId => $officerVisitors) {
            $officer = User::find($officerId);

            if (! $officer) {
                continue;
            }

            Mail::to($officer->email)->queue(new DailyReminderMail($officer, $officerVisitors));
        }

        $this->info("Queued daily reminders for {$byOfficer->count()} officer(s) covering {$visitors->count()} visitor(s).");

        return self::SUCCESS;
    }
}
