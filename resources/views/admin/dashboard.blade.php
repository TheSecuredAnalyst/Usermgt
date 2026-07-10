@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div x-data="dashboard()" x-init="loadTrend()">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-wide">First-Timers (month)</p>
            <p class="text-2xl font-semibold text-slate-800">{{ $kpis['total_first_timers'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-wide">Contacted</p>
            <p class="text-2xl font-semibold text-blue-600">{{ $kpis['total_contacted'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-wide">Visited</p>
            <p class="text-2xl font-semibold text-purple-600">{{ $kpis['total_visited'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-wide">Completed</p>
            <p class="text-2xl font-semibold text-green-600">{{ $kpis['completed'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-wide">Pending Visit</p>
            <p class="text-2xl font-semibold text-indigo-600">{{ $kpis['pending_visit'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-wide">Pending Follow-up</p>
            <p class="text-2xl font-semibold text-amber-600">{{ $kpis['pending_follow_up'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-wide">Overdue Follow-up</p>
            <p class="text-2xl font-semibold text-red-600">{{ $kpis['pending_follow_up_overdue'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-wide">FOTA Interest</p>
            <p class="text-2xl font-semibold text-slate-800">{{ $kpis['fota_interest'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-sm font-semibold text-slate-700 mb-2">New Visitors (last 8 weeks)</p>
            <canvas id="trendChart" height="180"></canvas>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-sm font-semibold text-slate-700 mb-2">Completion Rate (last 8 weeks)</p>
            <canvas id="rateChart" height="180"></canvas>
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('admin.reports.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">View full reports &rarr;</a>
    </div>
</div>

<script>
function dashboard() {
    return {
        async loadTrend() {
            const from = new Date();
            from.setDate(from.getDate() - 7 * 8);
            const params = new URLSearchParams({
                range: 'custom',
                from: from.toISOString().slice(0, 10),
                to: new Date().toISOString().slice(0, 10),
            });
            const res = await fetch('{{ route('admin.reports.data') }}?' + params.toString(), { headers: { Accept: 'application/json' } });
            const data = await res.json();

            new Chart(document.getElementById('trendChart'), {
                type: 'line',
                data: {
                    labels: data.weeklyTrend.map(w => w.label),
                    datasets: [{ label: 'New Visitors', data: data.weeklyTrend.map(w => w.count), borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,.1)', fill: true, tension: 0.3 }],
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } },
            });

            new Chart(document.getElementById('rateChart'), {
                type: 'bar',
                data: {
                    labels: data.completionRateTrend.map(w => w.label),
                    datasets: [{ label: 'Completion Rate %', data: data.completionRateTrend.map(w => w.rate), backgroundColor: '#22c55e' }],
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 100 } } },
            });
        },
    }
}
</script>
@endsection
