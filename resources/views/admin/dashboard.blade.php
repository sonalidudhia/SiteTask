@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold hover:text-gray-300 transition">SiteTask Admin</a>
        <div class="flex items-center space-x-4">
            <span class="text-sm">{{ auth()->user()->name }}</span>
            <a href="{{ route('admin.change-password') }}" class="text-sm text-gray-300 hover:text-white">Change Password</a>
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
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm font-medium mb-2">Projects</h3>
            <p class="text-3xl font-bold text-gray-800">{{ auth()->user()->projects->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm font-medium mb-2">Tasks</h3>
            <p class="text-3xl font-bold text-gray-800">{{ $totalTasks }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm font-medium mb-2">Workers</h3>
            <p class="text-3xl font-bold text-gray-800">{{ auth()->user()->workers->count() }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Tasks</h2>

            @if ($recentTasks->isEmpty())
            <div class="text-center py-8">
                <p class="text-gray-600 mb-4">No tasks created yet</p>
                <a href="{{ route('projects.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                    Go to projects to create tasks
                </a>
            </div>
            @else
            <div class="space-y-3">
                @foreach ($recentTasks as $task)
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-1">
                            <a href="{{ route('tasks.show', $task) }}" class="font-medium text-gray-900 hover:text-blue-600">
                                {{ $task->title }}
                            </a>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        @if ($task->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif ($task->status === 'completed') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                {{ ucfirst($task->status) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-4 text-sm text-gray-600">
                            <span>Project: <strong>{{ $task->project->name }}</strong></span>
                            <span>Assigned to: <strong>{{ $task->user->name }}</strong></span>
                            @if ($task->due_date)
                            <span>Due: <strong>{{ $task->due_date->format('M d, Y') }}</strong></span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('tasks.show', $task) }}" class="ml-4 text-blue-600 hover:text-blue-700 font-medium whitespace-nowrap">
                        View Task →
                    </a>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h2>

            <div class="space-y-3">
                <a href="{{ route('admin.tasks') }}" class="flex items-center gap-3 p-4 border-l-4 border-indigo-500 bg-indigo-50 rounded hover:bg-indigo-100 transition">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">All Tasks</p>
                        <p class="text-gray-600 text-sm">View tasks across projects</p>
                    </div>
                    <span class="text-indigo-600">→</span>
                </a>

                <a href="{{ route('projects.index') }}" class="flex items-center gap-3 p-4 border-l-4 border-blue-500 bg-blue-50 rounded hover:bg-blue-100 transition">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Projects</p>
                        <p class="text-gray-600 text-sm">Manage all projects</p>
                    </div>
                    <span class="text-blue-600">→</span>
                </a>

                <a href="{{ route('projects.create') }}" class="flex items-center gap-3 p-4 border-l-4 border-green-500 bg-green-50 rounded hover:bg-green-100 transition">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">New Project</p>
                        <p class="text-gray-600 text-sm">Create a project</p>
                    </div>
                    <span class="text-green-600">→</span>
                </a>

                <a href="{{ route('admin.workers.index') }}" class="flex items-center gap-3 p-4 border-l-4 border-purple-500 bg-purple-50 rounded hover:bg-purple-100 transition">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Workers</p>
                        <p class="text-gray-600 text-sm">Manage workers</p>
                    </div>
                    <span class="text-purple-600">→</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection