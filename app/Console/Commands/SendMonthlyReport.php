<?php

namespace App\Console\Commands;

use App\DataTransferObjects\ReportFilter;
use App\Mail\MonthlySummaryMail;
use App\Services\ExportService;
use App\Services\ReportService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendMonthlyReport extends Command
{
    protected $signature = 'visitation:send-monthly-report';

    protected $description = 'Email the office a summary of last month\'s visitation activity';

    public function handle(ReportService $reports, ExportService $exports): int
    {
        $filter = new ReportFilter(now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth());

        $pdf = $exports->export('pdf', $filter, null, 'Monthly Summary');
        $xlsx = $exports->export('xlsx', $filter, null, 'Monthly Summary');

        $officeEmails = config('visitation.office_emails');

        if (! empty($officeEmails)) {
            Mail::to($officeEmails)->queue(new MonthlySummaryMail(
                $pdf->file_path,
                $xlsx->file_path,
                $reports->kpis($filter),
                $filter->label(),
            ));
        }

        $this->info("Monthly summary queued for {$filter->label()}.");

        return self::SUCCESS;
    }
}
