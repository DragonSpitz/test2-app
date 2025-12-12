@extends('layout')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Add New Project</h1>
        <a href="{{ route('projects.index') }}" class="text-indigo-600 hover:underline">
            &larr; Back to list
        </a>
    </div>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 border border-red-400 rounded-lg" role="alert">
            <strong class="font-bold">Oops!</strong> There were some problems with ur input.
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.store') }}" method="POST" class="space-y-6">
        @csrf <!-- CSRF Token - very important for security -->

        <div>
            <label for="project_name" class="block text-sm font-medium text-gray-700">Project Name</label>
            <div class="mt-1">
                <input type="text" name="project_name" id="project_name" placeholder="Enter Project Name" value="{{ old('project_name') }}" required>
            </div>
            @error('project_name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="url" class="block text-sm font-medium text-gray-700">URL</label>
            <div class="mt-1">
                <input type="url" name="url" id="url" placeholder="http://example.com" value="{{ old('url') }}" required>
            </div>
            @error('url')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="text-right">
            <button type="submit" class="btn">
                Add Project
            </button>
        </div>
    </form>

@endsection