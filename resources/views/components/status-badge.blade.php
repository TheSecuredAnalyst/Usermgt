@props(['status'])
@php
    $value = $status instanceof \App\Enums\VisitorStatus ? $status : \App\Enums\VisitorStatus::from($status);
    $colors = [
        'gray' => 'bg-slate-100 text-slate-600',
        'blue' => 'bg-blue-100 text-blue-700',
        'indigo' => 'bg-indigo-100 text-indigo-700',
        'purple' => 'bg-purple-100 text-purple-700',
        'green' => 'bg-green-100 text-green-700',
        'amber' => 'bg-amber-100 text-amber-700',
        'red' => 'bg-red-100 text-red-700',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold '.$colors[$value->badgeColor()]]) }}>
    {{ $value->label() }}
</span>
