<?php

namespace App\Console\Commands;

use App\DataTransferObjects\ReportFilter;
use App\Mail\WeeklySummaryMail;
use App\Services\ExportService;
use App\Services\ReportService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendWeeklyReport extends Command
{
    protected $signature = 'visitation:send-weekly-report';

    protected $description = 'Email the office a summary of last week\'s visitation activity';

    public function handle(ReportService $reports, ExportService $exports): int
    {
        $filter = new ReportFilter(now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek());

        $pdf = $exports->export('pdf', $filter, null, 'Weekly Summary');
        $xlsx = $exports->export('xlsx', $filter, null, 'Weekly Summary');

        $officeEmails = config('visitation.office_emails');

        if (! empty($officeEmails)) {
            Mail::to($officeEmails)->queue(new WeeklySummaryMail(
                $pdf->file_path,
                $xlsx->file_path,
                $reports->kpis($filter),
                $filter->label(),
            ));
        }

        $this->info("Weekly summary queued for {$filter->label()}.");

        return self::SUCCESS;
    }
}
