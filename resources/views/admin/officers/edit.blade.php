@extends('layouts.app')

@section('title', 'Edit Account')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.officers.update', $officer) }}" class="space-y-4">
        @csrf
        @method('PUT')
        @include('admin.officers._form', ['officer' => $officer])

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.officers.index') }}" class="text-sm text-slate-500 hover:text-slate-700 px-4 py-2">Cancel</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg px-4 py-2">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
