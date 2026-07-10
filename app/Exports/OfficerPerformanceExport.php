<?php

namespace App\Exports;

use App\DataTransferObjects\ReportFilter;
use App\Services\ReportService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OfficerPerformanceExport implements FromCollection, WithHeadings
{
    public function __construct(private ReportFilter $filter) {}

    public function collection()
    {
        return app(ReportService::class)->officerBreakdown($this->filter)->map(fn ($row) => [
            $row['officer'],
            $row['assigned'],
            $row['completed'],
            $row['pending'],
        ]);
    }

    public function headings(): array
    {
        return ['Officer', 'Assigned', 'Completed', 'Pending Follow-up'];
    }
}
