@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-semibold text-gray-900 mb-6">Create Student</h1>

    <form method="POST" action="{{ route('students.store') }}" class="space-y-6">
        @csrf
        @include('students.partials.form', ['student' => null])
        <div class="flex justify-end gap-2">
            <a href="{{ route('students.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Save</button>
        </div>
    </form>
</div>
@endsection

