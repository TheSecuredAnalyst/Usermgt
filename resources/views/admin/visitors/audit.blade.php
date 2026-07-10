@extends('layouts.app')

@section('title', 'Audit Trail')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-slate-800">Audit Trail &mdash; {{ $visitor->first_name }} {{ $visitor->last_name }}</h2>
        <a href="{{ route('admin.visitors.show', $visitor) }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; Back to visitor</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">When</th>
                    <th class="px-4 py-3 text-left">Field</th>
                    <th class="px-4 py-3 text-left">Change</th>
                    <th class="px-4 py-3 text-left">By</th>
                    <th class="px-4 py-3 text-left">Reason</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $entry)
                    <tr>
                        <td class="px-4 py-3 text-slate-500">{{ $entry->created_at->format('M j, Y g:ia') }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $entry->field }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $entry->old_value ?? '—' }} &rarr; {{ $entry->new_value ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $entry->changedBy?->name ?? 'System' }}</td>
                        <td class="px-4 py-3 text-slate-400">{{ $entry->reason ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No audit history yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection
