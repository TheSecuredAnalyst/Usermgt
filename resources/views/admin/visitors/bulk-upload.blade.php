@extends('layouts.app')

@section('title', 'Bulk Upload Visitors')

@section('content')
<div class="max-w-2xl space-y-6">

    @if(session('importResult'))
        @php $result = session('importResult'); @endphp
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wide mb-3">Import Results</h3>
            <p class="text-sm text-green-700 mb-2">{{ $result['imported'] }} visitor(s) imported successfully.</p>

            @if(count($result['skipped']))
                <p class="text-sm font-medium text-amber-700 mt-3 mb-1">Skipped (duplicate phone):</p>
                <ul class="text-sm text-amber-700 list-disc list-inside space-y-0.5">
                    @foreach($result['skipped'] as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ul>
            @endif

            @if(count($result['failures']))
                <p class="text-sm font-medium text-red-700 mt-3 mb-1">Failed validation:</p>
                <ul class="text-sm text-red-700 list-disc list-inside space-y-0.5">
                    @foreach($result['failures'] as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wide mb-3">Bulk Upload Visitors</h3>
        <p class="text-sm text-slate-500 mb-4">
            Upload a CSV or Excel file with columns: <code class="text-xs bg-slate-100 px-1 py-0.5 rounded">first_name, last_name, phone, email, address, first_visit_date, is_first_timer, officer_email, fota_interest, notes</code>.
            Only <strong>first_name</strong>, <strong>last_name</strong>, <strong>phone</strong>, and <strong>first_visit_date</strong> are required.
            Rows with a phone number that already exists are skipped, not overwritten.
        </p>

        <a href="{{ route('admin.visitors.bulk-upload.template') }}" class="inline-block text-sm text-indigo-600 hover:text-indigo-800 font-medium mb-4">
            Download CSV template &darr;
        </a>

        <form method="POST" action="{{ route('admin.visitors.bulk-upload') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="file" name="file" accept=".csv,.txt,.xlsx,.xls" required
                   class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2">

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.visitors.index') }}" class="text-sm text-slate-500 hover:text-slate-700 px-4 py-2">Cancel</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg px-4 py-2">
                    Upload &amp; Import
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
