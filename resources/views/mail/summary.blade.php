<x-mail::message>
# {{ $title }} — {{ $periodLabel }}

<x-mail::table>
| Metric | Value |
|:-------|------:|
| First-Timers | {{ $kpis['total_first_timers'] }} |
| Contacted | {{ $kpis['total_contacted'] }} |
| Visited | {{ $kpis['total_visited'] }} |
| Completed | {{ $kpis['completed'] }} |
| Pending Visit | {{ $kpis['pending_visit'] }} |
| Pending Follow-up | {{ $kpis['pending_follow_up'] }} |
| FOTA Interest | {{ $kpis['fota_interest'] }} |
</x-mail::table>

Full details are attached as PDF and Excel.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
