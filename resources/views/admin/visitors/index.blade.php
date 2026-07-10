@extends('layouts.app')

@section('title', 'Visitors')

@section('content')
<div x-data="visitorsIndex()" x-init="load()">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex flex-wrap items-center gap-2">
            <input type="text" x-model="search" @input.debounce.300ms="load()" placeholder="Search name, phone, status&hellip;"
                   class="w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

            <select x-model="status" @change="load()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All statuses</option>
                @foreach(\App\Enums\VisitorStatus::cases() as $case)
                    <option value="{{ $case->value }}">{{ $case->label() }}</option>
                @endforeach
            </select>

            <select x-model="officerId" @change="load()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All officers</option>
                @foreach($officers as $officer)
                    <option value="{{ $officer->id }}">{{ $officer->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.visitors.bulk-upload.form') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg px-4 py-2 transition-colors">
                Bulk Upload
            </a>
            <a href="{{ route('admin.visitors.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg px-4 py-2 transition-colors">
                + Add Visitor
            </a>
        </div>
    </div>

    <form :action="'{{ route('admin.visitors.bulk-assign') }}'" method="POST" @submit="prepareBulkSubmit">
        @csrf
        <template x-for="id in selected" :key="id">
            <input type="hidden" name="visitor_ids[]" :value="id">
        </template>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-200 bg-slate-50" x-show="selected.length > 0" x-cloak>
                <span class="text-sm text-slate-600" x-text="selected.length + ' selected'"></span>
                <select name="officer_id" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm" required>
                    <option value="">Assign to officer&hellip;</option>
                    @foreach($officers as $officer)
                        <option value="{{ $officer->id }}">{{ $officer->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-lg px-3 py-1.5">
                    Bulk Assign
                </button>
            </div>

            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3 text-left w-8"><input type="checkbox" @change="toggleAll($event)"></th>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Phone</th>
                        <th class="px-4 py-3 text-left">Officer</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">First Visit</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="visitor in visitors" :key="visitor.id">
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3"><input type="checkbox" :value="visitor.id" @change="toggleOne(visitor.id, $event)"></td>
                            <td class="px-4 py-3 font-medium text-slate-800" x-text="visitor.first_name + ' ' + visitor.last_name"></td>
                            <td class="px-4 py-3 text-slate-500" x-text="visitor.phone"></td>
                            <td class="px-4 py-3 text-slate-500" x-text="visitor.officer ? visitor.officer.name : '—'"></td>
                            <td class="px-4 py-3" x-html="statusBadge(visitor.current_status)"></td>
                            <td class="px-4 py-3 text-slate-500" x-text="visitor.first_visit_date"></td>
                            <td class="px-4 py-3 text-right">
                                <a :href="'/admin/visitors/' + visitor.id" class="text-indigo-600 hover:text-indigo-800 font-medium">View</a>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!loading && visitors.length === 0" x-cloak>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">No visitors found.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </form>
</div>

<script>
function visitorsIndex() {
    return {
        visitors: [],
        selected: [],
        search: '',
        status: '',
        officerId: '',
        loading: false,
        badgeColors: {
            'New/Assigned': 'bg-slate-100 text-slate-600',
            'Contacted': 'bg-blue-100 text-blue-700',
            'Visit Scheduled': 'bg-indigo-100 text-indigo-700',
            'Visited': 'bg-purple-100 text-purple-700',
            'Completed': 'bg-green-100 text-green-700',
            'Pending Follow-up': 'bg-amber-100 text-amber-700',
            'Not Interested/Closed': 'bg-red-100 text-red-700',
        },
        statusBadge(status) {
            const cls = this.badgeColors[status] || 'bg-slate-100 text-slate-600';
            return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold ${cls}">${status}</span>`;
        },
        async load() {
            this.loading = true;
            const params = new URLSearchParams({ search: this.search, status: this.status, officer_id: this.officerId });
            const res = await fetch('{{ route('admin.visitors.data') }}?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            this.visitors = data.data;
            this.selected = [];
            this.loading = false;
        },
        toggleAll(e) {
            this.selected = e.target.checked ? this.visitors.map(v => v.id) : [];
        },
        toggleOne(id, e) {
            if (e.target.checked) {
                this.selected.push(id);
            } else {
                this.selected = this.selected.filter(x => x !== id);
            }
        },
        prepareBulkSubmit(e) {
            if (this.selected.length === 0) {
                e.preventDefault();
            }
        },
    }
}
</script>
@endsection
