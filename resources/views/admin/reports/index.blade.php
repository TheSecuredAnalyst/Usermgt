@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div x-data="reportsPage()" x-init="load()">
    <div class="flex flex-wrap items-center gap-2 mb-6">
        <select x-model="range" @change="load()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month" selected>This Month</option>
            <option value="year">This Year</option>
            <option value="custom">Custom</option>
        </select>

        <template x-if="range === 'custom'">
            <div class="flex items-center gap-2">
                <input type="date" x-model="from" @change="load()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <span class="text-slate-400">to</span>
                <input type="date" x-model="to" @change="load()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </template>

        <select x-model="officerId" @change="load()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All officers</option>
            @foreach($officers as $officer)
                <option value="{{ $officer->id }}">{{ $officer->name }}</option>
            @endforeach
        </select>

        <div class="ml-auto flex gap-2">
            <a :href="exportUrl('pdf')" class="text-sm bg-slate-800 hover:bg-slate-900 text-white rounded-lg px-3 py-2">Export PDF</a>
            <a :href="exportUrl('csv')" class="text-sm bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg px-3 py-2">CSV</a>
            <a :href="exportUrl('xlsx')" class="text-sm bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg px-3 py-2">Excel</a>
            <a href="{{ route('admin.reports.exports.index') }}" class="text-sm bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg px-3 py-2">History</a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <template x-for="card in kpiCards" :key="card.label">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs text-slate-400 uppercase tracking-wide" x-text="card.label"></p>
                <p class="text-2xl font-semibold text-slate-800" x-text="card.value"></p>
            </div>
        </template>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">Officer</th>
                    <th class="px-4 py-3 text-left">Assigned</th>
                    <th class="px-4 py-3 text-left">Completed</th>
                    <th class="px-4 py-3 text-left">Pending Follow-up</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <template x-for="row in officerBreakdown" :key="row.officer">
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-800" x-text="row.officer"></td>
                        <td class="px-4 py-3 text-slate-600" x-text="row.assigned"></td>
                        <td class="px-4 py-3 text-green-600" x-text="row.completed"></td>
                        <td class="px-4 py-3 text-amber-600" x-text="row.pending"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</div>

<script>
function reportsPage() {
    return {
        range: 'month',
        from: '',
        to: '',
        officerId: '',
        kpiCards: [],
        officerBreakdown: [],
        buildParams() {
            return new URLSearchParams({ range: this.range, from: this.from, to: this.to, officer_id: this.officerId });
        },
        exportUrl(format) {
            return '{{ url('admin/reports/export') }}/' + format + '?' + this.buildParams().toString();
        },
        async load() {
            const res = await fetch('{{ route('admin.reports.data') }}?' + this.buildParams().toString(), { headers: { Accept: 'application/json' } });
            const data = await res.json();
            this.kpiCards = [
                { label: 'First-Timers', value: data.kpis.total_first_timers },
                { label: 'Contacted', value: data.kpis.total_contacted },
                { label: 'Visited', value: data.kpis.total_visited },
                { label: 'Completed', value: data.kpis.completed },
                { label: 'Pending Visit', value: data.kpis.pending_visit },
                { label: 'Pending Follow-up', value: data.kpis.pending_follow_up },
                { label: 'Overdue Follow-up', value: data.kpis.pending_follow_up_overdue },
                { label: 'FOTA Interest', value: data.kpis.fota_interest },
            ];
            this.officerBreakdown = data.officerBreakdown;
        },
    }
}
</script>
@endsection
