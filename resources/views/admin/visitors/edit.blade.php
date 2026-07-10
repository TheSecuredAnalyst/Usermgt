@extends('layouts.app')

@section('title', 'Edit Visitor')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.visitors.update', $visitor) }}" class="space-y-4">
        @csrf
        @method('PUT')
        @include('admin.visitors._form', ['visitor' => $visitor])

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.visitors.show', $visitor) }}" class="text-sm text-slate-500 hover:text-slate-700 px-4 py-2">Cancel</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg px-4 py-2">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
