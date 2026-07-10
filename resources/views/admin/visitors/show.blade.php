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
            <div class="flex items-center gap-2">
                <x-status-badge :status="$visitor->current_status" />
                @if($visitor->status_locked_by_officer)
                    <span class="text-xs text-slate-400" title="Manually overridden">🔒</span>
                @endif
            </div>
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
            <div>
                <dt class="text-slate-400">Assigned Officer</dt>
                <dd class="text-slate-700">{{ $visitor->officer?->name ?? 'Unassigned' }}</dd>
            </div>
            <div>
                <dt class="text-slate-400">FOTA Interest</dt>
                <dd class="text-slate-700">{{ $visitor->fota_interest === null ? 'Not yet discussed' : ($visitor->fota_interest ? 'Yes' : 'No') }}</dd>
            </div>
            <div class="col-span-2">
                <dt class="text-slate-400">Address</dt>
                <dd class="text-slate-700">{{ $visitor->address ?: '—' }}</dd>
            </div>
            @if($visitor->notes)
            <div class="col-span-2">
                <dt class="text-slate-400">Notes</dt>
                <dd class="text-slate-700">{{ $visitor->notes }}</dd>
            </div>
            @endif
        </dl>

        <div class="flex flex-wrap items-center gap-2 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.visitors.edit', $visitor) }}" class="text-sm bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg px-3 py-1.5">Edit</a>
            <a href="{{ route('admin.visitors.audit', $visitor) }}" class="text-sm bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg px-3 py-1.5">Audit Trail</a>

            <form method="POST" action="{{ route('admin.visitors.status', $visitor) }}" class="flex items-center gap-2 ml-auto">
                @csrf
                @method('PATCH')
                <select name="status" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                    @foreach(\App\Enums\VisitorStatus::cases() as $case)
                        <option value="{{ $case->value }}" @selected($visitor->current_status === $case)>{{ $case->label() }}</option>
                    @endforeach
                </select>
                <button type="submit" class="text-sm bg-slate-800 hover:bg-slate-900 text-white rounded-lg px-3 py-1.5">Override</button>
            </form>

            @if($visitor->status_locked_by_officer)
            <form method="POST" action="{{ route('admin.visitors.status.release', $visitor) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="text-sm bg-amber-100 hover:bg-amber-200 text-amber-800 rounded-lg px-3 py-1.5">Release Lock</button>
            </form>
            @endif

            <form method="POST" action="{{ route('admin.visitors.destroy', $visitor) }}" onsubmit="return confirm('Remove this visitor?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm bg-red-50 hover:bg-red-100 text-red-700 rounded-lg px-3 py-1.5">Delete</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wide mb-4">Outreach History</h3>

        @forelse($visitor->outreachLogs as $log)
            <div class="border-l-2 border-slate-200 pl-4 pb-4 relative">
                <div class="absolute -left-[5px] top-1 w-2 h-2 rounded-full bg-indigo-400"></div>
                <p class="text-sm font-medium text-slate-700 capitalize">{{ $log->attempt_type }} attempt &middot; {{ $log->attempt_date->format('M j, Y g:ia') }}</p>
                <p class="text-xs text-slate-400">Logged by {{ $log->officer?->name ?? 'Admin' }}</p>
                @if($log->feedback_notes)
                    <p class="text-sm text-slate-600 mt-1">{{ $log->feedback_notes }}</p>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-400">No outreach attempts logged yet.</p>
        @endforelse
    </div>

    <x-outreach-form :action="route('admin.outreach.store', $visitor)" />
</div>
@endsection
