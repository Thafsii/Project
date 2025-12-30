@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Resume Details</h1>

    <div class="bg-white shadow rounded p-6 space-y-4">
        <div>
            <strong>Name:</strong> {{ $resume->user->name }}
        </div>

        <div>
            <strong>Email:</strong> {{ $resume->user->email }}
        </div>

        <div>
            <strong>Score:</strong> {{ $resume->score ?? 'N/A' }}
        </div>

        <div>
            <strong>Eligibility:</strong>
            <span class="px-2 py-1 text-xs rounded text-white
            {{ $resume->eligibility_status === 'eligible' ? 'bg-green-600' : 'bg-red-600' }}">
                {{ ucfirst($resume->eligibility_status) }}
            </span>
        </div>

        <div>
            <strong>Resume Content:</strong>
            <pre class="bg-gray-100 p-4 rounded text-sm overflow-auto">
{{ $resume->text }}
            </pre>
        </div>

        <div class="flex gap-4">
            <a href="{{ route('resumes.pdf', $resume->id) }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded">
                Download PDF
            </a>

            <a href="{{ route('resumes.index') }}"
               class="bg-gray-600 text-white px-4 py-2 rounded">
                Back
            </a>
        </div>
    </div>
</div>
@endsection
