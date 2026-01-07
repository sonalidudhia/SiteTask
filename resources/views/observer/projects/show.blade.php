@extends('layouts.app')

@section('title', $project->name)

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">{{ $project->name }}</h1>
            <a href="{{ route('observer.dashboard') }}" class="text-gray-400 text-sm hover:text-white">← Back to Dashboard</a>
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
    <div class="mb-8 bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Project Details</h2>
        <p class="text-gray-600 mb-4">{{ $project->description ?? 'No description provided' }}</p>
        <div class="grid grid-cols-3 gap-4 text-sm">
            <div>
                <span class="text-gray-600">Created:</span>
                <p class="font-semibold">{{ $project->created_at->format('M d, Y') }}</p>
            </div>
            <div>
                <span class="text-gray-600">Total Tasks:</span>
                <p class="font-semibold">{{ $tasks->count() }}</p>
            </div>
            <div>
                <span class="text-gray-600">Completed:</span>
                <p class="font-semibold">{{ $tasks->where('status', 'completed')->count() }}</p>
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Tasks</h2>

        @if ($tasks->count() > 0)
        <div class="grid grid-cols-1 gap-4">
            @foreach ($tasks as $task)
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6">
                <div class="flex items-start justify-between mb-3">
                    <a href="{{ route('observer.tasks.show', $task) }}" class="text-lg font-semibold text-blue-600 hover:text-blue-800">
                        {{ $task->title }}
                    </a>
                    <span class="px-3 py-1 rounded-full text-xs font-medium 
                                @if($task->status === 'completed') bg-green-100 text-green-800
                                @elseif($task->status === 'in_progress') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                </div>

                <p class="text-gray-600 mb-3 line-clamp-2">{{ $task->description ?? 'No description' }}</p>

                <div class="flex items-center justify-between text-sm text-gray-500">
                    <span>Assigned to: <strong>{{ $task->user?->name ?? 'Unassigned' }}</strong></span>
                    <span>Due: {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-gray-50 rounded-lg border border-gray-200 p-8 text-center">
            <p class="text-gray-600">No tasks in this project yet.</p>
        </div>
        @endif
    </div>
</div>
@endsection