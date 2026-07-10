@extends('layouts.app')

@section('title', 'Officers & Admins')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-semibold text-slate-800">Officers &amp; Admins</h2>
    <a href="{{ route('admin.officers.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg px-4 py-2">
        + Add Account
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="px-4 py-3 text-left">Name</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Role</th>
                <th class="px-4 py-3 text-left">Group</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($officers as $officer)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $officer->name }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $officer->email }}</td>
                    <td class="px-4 py-3 text-slate-500 capitalize">{{ $officer->role }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $officer->assigned_group ?: '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $officer->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $officer->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.officers.edit', $officer) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Edit</a>
                        @if($officer->is_active)
                        <form method="POST" action="{{ route('admin.officers.destroy', $officer) }}" class="inline" onsubmit="return confirm('Deactivate this account?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Deactivate</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $officers->links() }}</div>
@endsection
