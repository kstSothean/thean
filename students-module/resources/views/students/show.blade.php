@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Student Detail</h1>
        <div class="flex gap-2">
            @can('update', $student)
            <a href="{{ route('students.edit', $student) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Edit</a>
            @endcan
            <a href="{{ route('students.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Back</a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6 space-y-4">
        <div>
            <div class="text-sm text-gray-500">Code</div>
            <div class="text-gray-900">{{ $student->code }}</div>
        </div>
        <div>
            <div class="text-sm text-gray-500">Name</div>
            <div class="text-gray-900">{{ $student->name }}</div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <div class="text-sm text-gray-500">Gender</div>
                <div class="text-gray-900">{{ $student->gender }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">DOB</div>
                <div class="text-gray-900">{{ optional($student->dob)->format('Y-m-d') }}</div>
            </div>
        </div>
        <div>
            <div class="text-sm text-gray-500">Address</div>
            <div class="text-gray-900">{{ $student->address }}</div>
        </div>
        <div>
            <div class="text-sm text-gray-500">Guardian Name</div>
            <div class="text-gray-900">{{ $student->guardian_name }}</div>
        </div>
    </div>
</div>
@endsection

