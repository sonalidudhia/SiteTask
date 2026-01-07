@extends('layouts.app')

@section('title', 'Edit ' . $project->name)

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">SiteTask Admin</h1>
            <a href="{{ route('projects.show', $project) }}" class="text-gray-400 text-sm hover:text-white">← Back to Project</a>
        </div>
        <div class="flex items-center space-x-4">
            <span class="text-sm">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-sm font-medium transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="max-w-2xl mx-auto px-6 py-8">
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Edit Project</h2>

    @if ($errors->any())
    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-red-700">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
            <li class="text-sm">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('projects.update', $project) }}" method="POST" class="bg-white rounded-lg shadow p-8 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Project Name</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $project->name) }}"
                required
                placeholder="e.g., My Awesome Website"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
            <textarea
                name="description"
                id="description"
                rows="5"
                placeholder="Describe your project..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="flex gap-4">
            <button
                type="submit"
                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                Update Project
            </button>
            <a
                href="{{ route('projects.show', $project) }}"
                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection