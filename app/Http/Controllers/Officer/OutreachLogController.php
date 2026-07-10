<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\OutreachLog;
use App\Models\Visitor;
use Illuminate\Http\Request;

class OutreachLogController extends Controller
{
    public function store(Request $request, Visitor $visitor)
    {
        $this->authorize('logOutreach', $visitor);

        $data = $request->validate([
            'attempt_type' => 'required|in:call,text,visit',
            'attempt_date' => 'required|date',
            'connected' => 'nullable|boolean',
            'fota_discussed' => 'nullable|boolean',
            'visit_scheduled' => 'nullable|boolean',
            'scheduled_visit_date' => 'nullable|date',
            'sms_sent' => 'nullable|boolean',
            'sms_content' => 'nullable|string',
            'visited' => 'nullable|boolean',
            'conversation_summary' => 'nullable|string',
            'spiritual_notes' => 'nullable|string',
            'not_interested' => 'nullable|boolean',
            'next_follow_up_date' => 'nullable|date',
            'feedback_notes' => 'nullable|string',
        ]);

        OutreachLog::create([
            ...$data,
            'visitor_id' => $visitor->id,
            'officer_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Outreach attempt logged.');
    }
}
