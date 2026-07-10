<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        h1 { font-size: 18px; margin-bottom: 0; }
        p.subtitle { color: #64748b; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e2e8f0; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; }
        .kpis { display: table; width: 100%; margin-top: 16px; }
        .kpi { display: table-cell; padding: 8px; border: 1px solid #e2e8f0; text-align: center; }
        .kpi-value { font-size: 16px; font-weight: bold; }
        .kpi-label { color: #64748b; font-size: 10px; text-transform: uppercase; }
    </style>
</head>
<body>
    <h1>{{ $reportName }}</h1>
    <p class="subtitle">{{ $filter->label() }}</p>

    <div class="kpis">
        <div class="kpi"><div class="kpi-value">{{ $kpis['total_first_timers'] }}</div><div class="kpi-label">First-Timers</div></div>
        <div class="kpi"><div class="kpi-value">{{ $kpis['total_contacted'] }}</div><div class="kpi-label">Contacted</div></div>
        <div class="kpi"><div class="kpi-value">{{ $kpis['total_visited'] }}</div><div class="kpi-label">Visited</div></div>
        <div class="kpi"><div class="kpi-value">{{ $kpis['completed'] }}</div><div class="kpi-label">Completed</div></div>
        <div class="kpi"><div class="kpi-value">{{ $kpis['pending_visit'] }}</div><div class="kpi-label">Pending Visit</div></div>
        <div class="kpi"><div class="kpi-value">{{ $kpis['pending_follow_up'] }}</div><div class="kpi-label">Pending Follow-up</div></div>
        <div class="kpi"><div class="kpi-value">{{ $kpis['fota_interest'] }}</div><div class="kpi-label">FOTA Interest</div></div>
    </div>

    <table>
        <thead>
            <tr><th>Officer</th><th>Assigned</th><th>Completed</th><th>Pending Follow-up</th></tr>
        </thead>
        <tbody>
            @foreach($officerBreakdown as $row)
                <tr>
                    <td>{{ $row['officer'] }}</td>
                    <td>{{ $row['assigned'] }}</td>
                    <td>{{ $row['completed'] }}</td>
                    <td>{{ $row['pending'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
