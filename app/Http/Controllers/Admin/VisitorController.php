<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VisitorStatus;
use App\Http\Controllers\Controller;
use App\Imports\VisitorsImport;
use App\Models\User;
use App\Models\Visitor;
use App\Services\AuditService;
use App\Services\VisitorStatusEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;

class VisitorController extends Controller
{
    public function __construct(private AuditService $audit, private VisitorStatusEngine $statusEngine) {}

    public function index(Request $request)
    {
        $officers = User::where('role', 'officer')->orderBy('name')->get();

        return view('admin.visitors.index', compact('officers'));
    }

    /**
     * JSON endpoint powering the searchable/filterable visitor table without full page reloads.
     */
    public function data(Request $request)
    {
        $query = Visitor::query()->with('officer');

        if ($term = $request->string('search')->trim()->toString()) {
            $query->search($term);
        }

        if ($status = $request->string('status')->toString()) {
            $query->status($status);
        }

        if ($officerId = $request->integer('officer_id')) {
            $query->assignedTo($officerId);
        }

        $visitors = $query->orderByDesc('created_at')->paginate(20);

        return response()->json($visitors);
    }

    public function create()
    {
        $officers = User::where('role', 'officer')->orderBy('name')->get();

        return view('admin.visitors.create', compact('officers'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $visitor = Visitor::create([
            ...$data,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.visitors.show', $visitor)->with('success', 'Visitor added.');
    }

    public function show(Visitor $visitor)
    {
        $visitor->load(['officer', 'outreachLogs.officer', 'auditLogs.changedBy']);

        return view('admin.visitors.show', compact('visitor'));
    }

    public function edit(Visitor $visitor)
    {
        $officers = User::where('role', 'officer')->orderBy('name')->get();

        return view('admin.visitors.edit', compact('visitor', 'officers'));
    }

    public function update(Request $request, Visitor $visitor)
    {
        $data = $this->validated($request);

        if ((int) $data['assigned_officer_id'] !== (int) $visitor->assigned_officer_id) {
            $this->audit->log(
                $visitor,
                'assigned_officer_id',
                $visitor->assigned_officer_id,
                $data['assigned_officer_id'],
                $request->user(),
                'Reassigned via edit form'
            );
        }

        $visitor->update($data);

        return redirect()->route('admin.visitors.show', $visitor)->with('success', 'Visitor updated.');
    }

    public function destroy(Visitor $visitor)
    {
        $visitor->delete();

        return redirect()->route('admin.visitors.index')->with('success', 'Visitor removed.');
    }

    public function bulkAssign(Request $request)
    {
        $data = $request->validate([
            'visitor_ids' => 'required|array|min:1',
            'visitor_ids.*' => 'integer|exists:visitors,id',
            'officer_id' => 'required|exists:users,id',
        ]);

        $visitors = Visitor::whereIn('id', $data['visitor_ids'])->get();

        foreach ($visitors as $visitor) {
            if ((int) $visitor->assigned_officer_id !== (int) $data['officer_id']) {
                $this->audit->log(
                    $visitor,
                    'assigned_officer_id',
                    $visitor->assigned_officer_id,
                    $data['officer_id'],
                    $request->user(),
                    'Bulk reassignment'
                );
                $visitor->update(['assigned_officer_id' => $data['officer_id']]);
            }
        }

        return back()->with('success', count($visitors).' visitor(s) reassigned.');
    }

    public function updateStatus(Request $request, Visitor $visitor)
    {
        $data = $request->validate([
            'status' => 'required|string',
        ]);

        $status = VisitorStatus::from($data['status']);
        $this->statusEngine->forceOverride($visitor, $status, $request->user());

        return back()->with('success', 'Status updated.');
    }

    public function releaseStatusLock(Visitor $visitor)
    {
        $this->statusEngine->releaseOverride($visitor);

        return back()->with('success', 'Status lock released; status will auto-compute again.');
    }

    public function auditTrail(Visitor $visitor)
    {
        $logs = $visitor->auditLogs()->with('changedBy')->paginate(25);

        return view('admin.visitors.audit', compact('visitor', 'logs'));
    }

    public function bulkUploadForm()
    {
        return view('admin.visitors.bulk-upload');
    }

    public function bulkUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:5120',
        ]);

        $import = new VisitorsImport($request->user()->id);
        Excel::import($import, $request->file('file'));

        $failures = collect($import->failures())->map(
            fn ($failure) => 'Row '.$failure->row().' ('.$failure->attribute().'): '.implode(' ', $failure->errors())
        )->all();

        return back()->with('importResult', [
            'imported' => $import->imported,
            'skipped' => $import->skippedDuplicates,
            'failures' => $failures,
        ]);
    }

    public function bulkUploadTemplate()
    {
        $csv = implode(',', [
            'first_name', 'last_name', 'phone', 'email', 'address',
            'first_visit_date', 'is_first_timer', 'officer_email', 'fota_interest', 'notes',
        ])."\n".implode(',', [
            'Jane', 'Doe', '08012345678', 'jane@example.com', '12 Church Rd',
            '2026-07-01', 'yes', 'officer1@fota.church', 'yes', 'Came with a friend',
        ])."\n";

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="visitors-import-template.csv"',
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string',
            'first_visit_date' => 'required|date',
            'is_first_timer' => 'boolean',
            'assigned_officer_id' => 'nullable|exists:users,id',
            'fota_interest' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);
    }
}
