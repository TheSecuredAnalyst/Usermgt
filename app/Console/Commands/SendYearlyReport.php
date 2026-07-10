<?php

namespace App\Console\Commands;

use App\DataTransferObjects\ReportFilter;
use App\Mail\YearlySummaryMail;
use App\Services\ExportService;
use App\Services\ReportService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendYearlyReport extends Command
{
    protected $signature = 'visitation:send-yearly-report';

    protected $description = 'Email the office a summary of last year\'s visitation activity';

    public function handle(ReportService $reports, ExportService $exports): int
    {
        $filter = new ReportFilter(now()->subYearNoOverflow()->startOfYear(), now()->subYearNoOverflow()->endOfYear());

        $pdf = $exports->export('pdf', $filter, null, 'Yearly Summary');
        $xlsx = $exports->export('xlsx', $filter, null, 'Yearly Summary');

        $officeEmails = config('visitation.office_emails');

        if (! empty($officeEmails)) {
            Mail::to($officeEmails)->queue(new YearlySummaryMail(
                $pdf->file_path,
                $xlsx->file_path,
                $reports->kpis($filter),
                $filter->label(),
            ));
        }

        $this->info("Yearly summary queued for {$filter->label()}.");

        return self::SUCCESS;
    }
}
