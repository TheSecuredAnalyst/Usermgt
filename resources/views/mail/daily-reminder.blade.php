<x-mail::message>
# Visits &amp; Follow-ups Due Today

Hi {{ $officer->name }},

You have {{ $visitorsDueToday->count() }} visitor(s) with a visit or follow-up due today:

<x-mail::table>
| Name | Phone | Status | Due |
|:-----|:------|:-------|:----|
@foreach($visitorsDueToday as $visitor)
| {{ $visitor->first_name }} {{ $visitor->last_name }} | {{ $visitor->phone }} | {{ $visitor->current_status->label() }} | Today |
@endforeach
</x-mail::table>

<x-mail::button :url="url('/officer')">
View My Visitors
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
