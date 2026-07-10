<?php

namespace App\Http\Controllers\Admin;

use App\DataTransferObjects\ReportFilter;
use App\Http\Controllers\Controller;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function __construct(private ReportService $reports) {}

    public function index()
    {
        $filter = ReportFilter::fromRequestInput('month', null, null, null);
        $kpis = $this->reports->kpis($filter);

        return view('admin.dashboard', compact('kpis'));
    }
}
