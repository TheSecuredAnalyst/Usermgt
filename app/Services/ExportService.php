<?php

namespace App\Services;

use App\DataTransferObjects\ReportFilter;
use App\Exports\OfficerPerformanceExport;
use App\Exports\VisitorsExport;
use App\Models\ReportExport;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ExportService
{
    public function __construct(private ReportService $reports) {}

    public function export(string $format, ReportFilter $filter, ?User $actor, string $reportName = 'Visitor Report'): ReportExport
    {
        $directory = 'exports/'.$filter->from->format('Y').'/'.$filter->from->format('m');
        $filename = Str::slug($reportName).'-'.now()->format('YmdHis').'.'.$format;
        $path = $directory.'/'.$filename;

        match ($format) {
            'pdf' => Storage::put($path, Pdf::loadView('exports.report', [
                'reportName' => $reportName,
                'filter' => $filter,
                'kpis' => $this->reports->kpis($filter),
                'officerBreakdown' => $this->reports->officerBreakdown($filter),
            ])->output()),
            'csv' => Excel::store(new VisitorsExport($filter), $path, 'local'),
            'xlsx' => Excel::store(new VisitorsExport($filter), $path, 'local'),
            default => throw new \InvalidArgumentException("Unsupported export format [{$format}]"),
        };

        return ReportExport::create([
            'type' => $format,
            'report_name' => $reportName,
            'filters' => [
                'from' => $filter->from->toDateString(),
                'to' => $filter->to->toDateString(),
                'officer_id' => $filter->officerId,
            ],
            'file_path' => $path,
            'generated_by' => $actor?->id,
        ]);
    }

    public function exportOfficerPerformance(ReportFilter $filter, ?User $actor): ReportExport
    {
        $directory = 'exports/'.$filter->from->format('Y').'/'.$filter->from->format('m');
        $filename = 'officer-performance-'.now()->format('YmdHis').'.xlsx';
        $path = $directory.'/'.$filename;

        Excel::store(new OfficerPerformanceExport($filter), $path, 'local');

        return ReportExport::create([
            'type' => 'xlsx',
            'report_name' => 'Officer Performance',
            'filters' => [
                'from' => $filter->from->toDateString(),
                'to' => $filter->to->toDateString(),
                'officer_id' => $filter->officerId,
            ],
            'file_path' => $path,
            'generated_by' => $actor?->id,
        ]);
    }
}
