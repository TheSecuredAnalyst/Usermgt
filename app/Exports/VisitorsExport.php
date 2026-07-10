<?php

namespace App\Exports;

use App\DataTransferObjects\ReportFilter;
use App\Models\Visitor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VisitorsExport implements FromCollection, WithHeadings
{
    public function __construct(private ReportFilter $filter) {}

    public function collection()
    {
        $query = Visitor::query()
            ->with('officer')
            ->whereBetween('first_visit_date', [$this->filter->from, $this->filter->to]);

        if ($this->filter->officerId) {
            $query->where('assigned_officer_id', $this->filter->officerId);
        }

        return $query->orderBy('first_visit_date')->get()->map(fn (Visitor $v) => [
            $v->first_name,
            $v->last_name,
            $v->phone,
            $v->email,
            $v->first_visit_date->format('Y-m-d'),
            $v->officer?->name ?? 'Unassigned',
            $v->current_status->label(),
            $v->fota_interest === null ? '' : ($v->fota_interest ? 'Yes' : 'No'),
        ]);
    }

    public function headings(): array
    {
        return ['First Name', 'Last Name', 'Phone', 'Email', 'First Visit Date', 'Officer', 'Status', 'FOTA Interest'];
    }
}
