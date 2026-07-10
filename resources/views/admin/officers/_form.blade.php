@php $o = $officer ?? null; @endphp

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name', $o->name ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $o->email ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $o->phone ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Assigned Group</label>
        <input type="text" name="assigned_group" value="{{ old('assigned_group', $o->assigned_group ?? '') }}" placeholder="e.g. Youth, Ushering"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Role</label>
        <select name="role" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="officer" @selected(old('role', $o->role ?? 'officer') === 'officer')>Officer</option>
            <option value="admin" @selected(old('role', $o->role ?? '') === 'admin')>Admin</option>
        </select>
    </div>
    @if($o)
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
        <select name="is_active" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="1" @selected(old('is_active', $o->is_active) == 1)>Active</option>
            <option value="0" @selected(old('is_active', $o->is_active) == 0)>Inactive</option>
        </select>
    </div>
    @endif
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">{{ $o ? 'New Password (leave blank to keep current)' : 'Password' }}</label>
    <input type="password" name="password" {{ $o ? '' : 'required' }}
           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
</div>
