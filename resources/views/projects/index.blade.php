@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">SiteTask {{ auth()->user()->isObserver() ? 'Observer' : 'Admin' }}</h1>
            <a href="{{ auth()->user()->isObserver() ? route('observer.dashboard') : route('admin.dashboard') }}" class="text-gray-400 text-sm hover:text-white">← Back to Dashboard</a>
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

<div class="max-w-7xl mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Projects</h2>
        @if(!auth()->user()->isObserver())
        <a href="{{ route('projects.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-medium transition">
            + New Project
        </a>
        @endif
    </div>

    @if (session('success'))
    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded text-green-700">
        {{ session('success') }}
    </div>
    @endif

    @if ($projects->isEmpty())
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <p class="text-gray-600 mb-4">No projects yet</p>
        @if(!auth()->user()->isObserver())
        <a href="{{ route('projects.create') }}" class="text-blue-600 hover:text-blue-700 font-medium">
            Create your first project
        </a>
        @endif
    </div>
    @else
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Description</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Created</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($projects as $project)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        {{ $project->name }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ Str::limit($project->description, 50) ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $project->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                            View
                        </a>
                        @if(!auth()->user()->isObserver())
                        <a href="{{ route('projects.edit', $project) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                            Edit
                        </a>
                        <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                                Delete
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection