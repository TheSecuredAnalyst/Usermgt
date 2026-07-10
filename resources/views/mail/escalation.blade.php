<x-mail::message>
# Visitor Pending Follow-up

**{{ $visitor->first_name }} {{ $visitor->last_name }}** ({{ $visitor->phone }}) has been in **Pending Follow-up** status for more than 3 days without a new outreach log.

- Assigned Officer: {{ $visitor->officer?->name ?? 'Unassigned' }}
- First Visit: {{ $visitor->first_visit_date->format('M j, Y') }}

<x-mail::button :url="url('/admin/visitors/'.$visitor->id)">
View Visitor
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
