<?php

namespace App\Http\Controllers\Admin;

use App\DataTransferObjects\ReportFilter;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ExportService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports, private ExportService $exports) {}

    public function index(Request $request)
    {
        $officers = User::where('role', 'officer')->orderBy('name')->get();

        return view('admin.reports.index', compact('officers'));
    }

    public function data(Request $request)
    {
        $filter = $this->filterFromRequest($request);

        return response()->json([
            'kpis' => $this->reports->kpis($filter),
            'officerBreakdown' => $this->reports->officerBreakdown($filter)->values(),
            'weeklyTrend' => $this->reports->weeklyTrend($filter),
            'completionRateTrend' => $this->reports->completionRateTrend($filter),
        ]);
    }

    public function export(Request $request, string $format)
    {
        $filter = $this->filterFromRequest($request);

        $export = $this->exports->export($format, $filter, $request->user());

        return response()->download(Storage::path($export->file_path))->deleteFileAfterSend(false);
    }

    private function filterFromRequest(Request $request): ReportFilter
    {
        return ReportFilter::fromRequestInput(
            $request->string('range', 'month')->toString(),
            $request->string('from')->toString() ?: null,
            $request->string('to')->toString() ?: null,
            $request->integer('officer_id') ?: null,
        );
    }
}
