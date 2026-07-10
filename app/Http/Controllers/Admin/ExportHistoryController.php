<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReportExport;
use Illuminate\Support\Facades\Storage;

class ExportHistoryController extends Controller
{
    public function index()
    {
        $exports = ReportExport::with('generator')->orderByDesc('created_at')->paginate(20);

        return view('admin.reports.exports.index', compact('exports'));
    }

    public function download(ReportExport $export)
    {
        return response()->download(Storage::path($export->file_path))->deleteFileAfterSend(false);
    }
}
