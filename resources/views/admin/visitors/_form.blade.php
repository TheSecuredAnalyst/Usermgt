@php $v = $visitor; @endphp

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">First Name</label>
        <input type="text" name="first_name" value="{{ old('first_name', $v->first_name ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name', $v->last_name ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $v->phone ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $v->email ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
    <textarea name="address" rows="2"
              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('address', $v->address ?? '') }}</textarea>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">First Visit Date</label>
        <input type="date" name="first_visit_date" value="{{ old('first_visit_date', isset($v) ? $v->first_visit_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Assign to Officer</label>
        <select name="assigned_officer_id"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">Unassigned</option>
            @foreach($officers as $officer)
                <option value="{{ $officer->id }}" @selected(old('assigned_officer_id', $v->assigned_officer_id ?? null) == $officer->id)>{{ $officer->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="flex items-center gap-6">
    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="hidden" name="is_first_timer" value="0">
        <input type="checkbox" name="is_first_timer" value="1" @checked(old('is_first_timer', $v->is_first_timer ?? true))
               class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
        First-timer
    </label>
    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="hidden" name="fota_interest" value="0">
        <input type="checkbox" name="fota_interest" value="1" @checked(old('fota_interest', $v->fota_interest ?? false))
               class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
        FOTA interest
    </label>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Notes</label>
    <textarea name="notes" rows="3"
              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes', $v->notes ?? '') }}</textarea>
</div>
