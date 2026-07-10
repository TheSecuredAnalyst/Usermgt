@extends('layouts.app')

@section('title', $visitor->first_name.' '.$visitor->last_name)

@section('content')
<div class="max-w-3xl space-y-6">

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">{{ $visitor->first_name }} {{ $visitor->last_name }}</h2>
                <p class="text-sm text-slate-500">First visited {{ $visitor->first_visit_date->format('M j, Y') }}</p>
            </div>
            <x-status-badge :status="$visitor->current_status" />
        </div>

        <dl class="grid grid-cols-2 gap-4 text-sm mb-4">
            <div>
                <dt class="text-slate-400">Phone</dt>
                <dd class="text-slate-700">{{ $visitor->phone }}</dd>
            </div>
            <div>
                <dt class="text-slate-400">Email</dt>
                <dd class="text-slate-700">{{ $visitor->email ?: '—' }}</dd>
            </div>
            <div class="col-span-2">
                <dt class="text-slate-400">Address</dt>
                <dd class="text-slate-700">{{ $visitor->address ?: '—' }}</dd>
            </div>
            @if($visitor->notes)
            <div class="col-span-2">
                <dt class="text-slate-400">Notes from admin</dt>
                <dd class="text-slate-700">{{ $visitor->notes }}</dd>
            </div>
            @endif
        </dl>

        <form method="POST" action="{{ route('officer.visitors.status', $visitor) }}" class="flex items-center gap-2 pt-4 border-t border-slate-100">
            @csrf
            @method('PATCH')
            <label class="text-sm text-slate-500">Manually set status:</label>
            <select name="status" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                @foreach(\App\Enums\VisitorStatus::cases() as $case)
                    <option value="{{ $case->value }}" @selected($visitor->current_status === $case)>{{ $case->label() }}</option>
                @endforeach
            </select>
            <button type="submit" class="text-sm bg-slate-800 hover:bg-slate-900 text-white rounded-lg px-3 py-1.5">Override</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wide mb-4">Outreach History</h3>

        @forelse($visitor->outreachLogs as $log)
            <div class="border-l-2 border-slate-200 pl-4 pb-4 relative">
                <div class="absolute -left-[5px] top-1 w-2 h-2 rounded-full bg-indigo-400"></div>
                <p class="text-sm font-medium text-slate-700 capitalize">{{ $log->attempt_type }} attempt &middot; {{ $log->attempt_date->format('M j, Y g:ia') }}</p>
                @if($log->feedback_notes)
                    <p class="text-sm text-slate-600 mt-1">{{ $log->feedback_notes }}</p>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-400">No outreach attempts logged yet.</p>
        @endforelse
    </div>

    <x-outreach-form :action="route('officer.outreach.store', $visitor)" />
</div>
@endsection
