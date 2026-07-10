@extends('layouts.app')

@section('title', 'My Visitors')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs text-slate-400 uppercase tracking-wide">Assigned</p>
        <p class="text-2xl font-semibold text-slate-800">{{ $kpis['assigned'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs text-slate-400 uppercase tracking-wide">Visit Scheduled</p>
        <p class="text-2xl font-semibold text-indigo-600">{{ $kpis['visit_scheduled'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs text-slate-400 uppercase tracking-wide">Pending Follow-up</p>
        <p class="text-2xl font-semibold text-amber-600">{{ $kpis['pending_follow_up'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs text-slate-400 uppercase tracking-wide">Completed</p>
        <p class="text-2xl font-semibold text-green-600">{{ $kpis['completed'] }}</p>
    </div>
</div>

<form method="GET" class="flex flex-wrap items-center gap-2 mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, phone&hellip;"
           class="w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">All statuses</option>
        @foreach(\App\Enums\VisitorStatus::cases() as $case)
            <option value="{{ $case->value }}" @selected(request('status') === $case->value)>{{ $case->label() }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg px-4 py-2">Filter</button>
</form>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="px-4 py-3 text-left">Name</th>
                <th class="px-4 py-3 text-left">Phone</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">First Visit</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($visitors as $visitor)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $visitor->first_name }} {{ $visitor->last_name }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $visitor->phone }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$visitor->current_status" /></td>
                    <td class="px-4 py-3 text-slate-500">{{ $visitor->first_visit_date->format('M j, Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('officer.visitors.show', $visitor) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No visitors assigned to you yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $visitors->links() }}</div>
@endsection
