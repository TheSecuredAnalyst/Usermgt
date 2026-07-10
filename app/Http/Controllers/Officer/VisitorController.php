<?php

namespace App\Http\Controllers\Officer;

use App\Enums\VisitorStatus;
use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Services\VisitorStatusEngine;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function __construct(private VisitorStatusEngine $statusEngine) {}

    public function show(Visitor $visitor)
    {
        $this->authorize('view', $visitor);

        $visitor->load('outreachLogs');

        return view('officer.visitors.show', compact('visitor'));
    }

    public function updateStatus(Request $request, Visitor $visitor)
    {
        $this->authorize('update', $visitor);

        $data = $request->validate([
            'status' => 'required|string',
        ]);

        $status = VisitorStatus::from($data['status']);
        $this->statusEngine->forceOverride($visitor, $status, $request->user());

        return back()->with('success', 'Status updated.');
    }
}
