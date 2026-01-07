@extends('layouts.app')

@section('title', 'Observer Dashboard')

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">SiteTask Observer</h1>
            <p class="text-gray-400 text-sm">Read-only access to all projects and tasks</p>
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
    @if(!auth()->user()->canViewProjects())
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
        <p class="text-yellow-700">
            <strong>Access Restricted:</strong> You do not have permission to view projects at this time. Contact your administrator to request access.
        </p>
    </div>
    @else
    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm font-medium mb-2">Projects</h3>
            <p class="text-3xl font-bold text-gray-800">{{ $totalProjects }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm font-medium mb-2">Total Tasks</h3>
            <p class="text-3xl font-bold text-gray-800">{{ $totalTasks }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm font-medium mb-2">Pending Tasks</h3>
            <p class="text-3xl font-bold text-yellow-600">{{ $pendingTasks->count() }}</p>
        </div>
    </div>

    {{-- Tasks Section with Status Tabs --}}
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">All Tasks</h2>
            <a href="{{ route('observer.tasks.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium transition">
                View All Tasks
            </a>
        </div>

        {{-- Task Tabs --}}
        <div class="flex gap-2 mb-6 border-b border-gray-200">
            <button onclick="switchTab('pending')" id="tab-pending" class="tab-button px-4 py-3 font-medium text-sm border-b-2 border-blue-600 text-blue-600 transition">
                Pending <span class="ml-1 bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs">{{ $pendingTasks->count() }}</span>
            </button>
            <button onclick="switchTab('completed')" id="tab-completed" class="tab-button px-4 py-3 font-medium text-sm border-b-2 border-transparent text-gray-600 hover:text-gray-900 transition">
                Completed <span class="ml-1 bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full text-xs">{{ $completedTasks->count() }}</span>
            </button>
        </div>

        {{-- Pending Tasks Tab --}}
        <div id="pending-content" class="tab-content">
            @if ($pendingTasks->isEmpty())
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-500 text-sm mb-2">No pending tasks</p>
                <p class="text-gray-400 text-xs">All tasks are completed</p>
            </div>
            @else
            <div class="space-y-4">
                @foreach ($pendingTasks as $task)
                <div class="bg-white rounded-lg shadow p-4 hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h4 class="font-medium text-gray-900">{{ $task->title }}</h4>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-4 flex-wrap text-sm text-gray-600">
                                <span>Project: <strong>{{ $task->project->name }}</strong></span>
                                <span>Assigned to: <strong>{{ $task->user->name ?? 'Unassigned' }}</strong></span>
                                @if ($task->due_date)
                                <span>Due: <strong>{{ $task->due_date->format('M d, Y') }}</strong></span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('observer.tasks.show', $task) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition whitespace-nowrap">
                            View Task
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Completed Tasks Tab --}}
        <div id="completed-content" class="tab-content hidden">
            @if ($completedTasks->isEmpty())
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-500 text-sm mb-2">No completed tasks yet</p>
                <p class="text-gray-400 text-xs">Completed tasks will appear here</p>
            </div>
            @else
            <div class="space-y-4">
                @foreach ($completedTasks as $task)
                <div class="bg-white rounded-lg shadow p-4 hover:shadow-md transition opacity-75">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h4 class="font-medium text-gray-900 line-through">{{ $task->title }}</h4>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-4 flex-wrap text-sm text-gray-600">
                                <span>Project: <strong>{{ $task->project->name }}</strong></span>
                                <span>Assigned to: <strong>{{ $task->user->name ?? 'Unassigned' }}</strong></span>
                                @if ($task->due_date)
                                <span>Due: <strong>{{ $task->due_date->format('M d, Y') }}</strong></span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('observer.tasks.show', $task) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition whitespace-nowrap">
                            View Task
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- Projects Section --}}
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Projects Overview</h2>
            <a href="{{ route('projects.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-medium transition">
                View All Projects
            </a>
        </div>

        @if ($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($projects as $project)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $project->name }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-2 text-sm">{{ $project->description ?? 'No description' }}</p>
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <span>{{ $project->tasks()->count() }} tasks</span>
                        <span>Created: {{ $project->created_at->format('M d, Y') }}</span>
                    </div>
                    <a href="{{ route('observer.projects.show', $project) }}" class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm transition">
                        View Project
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-gray-50 rounded-lg border border-gray-200 p-8 text-center">
            <p class="text-gray-600">No projects available.</p>
        </div>
        @endif
    </div>
    @endif
</div>

<script>
    function switchTab(tab) {
        // Hide all tabs
        document.getElementById('pending-content').classList.add('hidden');
        document.getElementById('completed-content').classList.add('hidden');

        // Show selected tab
        document.getElementById(tab + '-content').classList.remove('hidden');

        // Update tab styles
        document.getElementById('tab-pending').classList.remove('border-blue-600', 'text-blue-600');
        document.getElementById('tab-pending').classList.add('border-transparent', 'text-gray-600', 'hover:text-gray-900');

        document.getElementById('tab-completed').classList.remove('border-blue-600', 'text-blue-600');
        document.getElementById('tab-completed').classList.add('border-transparent', 'text-gray-600', 'hover:text-gray-900');

        // Highlight active tab
        if (tab === 'pending') {
            document.getElementById('tab-pending').classList.remove('border-transparent', 'text-gray-600', 'hover:text-gray-900');
            document.getElementById('tab-pending').classList.add('border-blue-600', 'text-blue-600');
        } else if (tab === 'completed') {
            document.getElementById('tab-completed').classList.remove('border-transparent', 'text-gray-600', 'hover:text-gray-900');
            document.getElementById('tab-completed').classList.add('border-blue-600', 'text-blue-600');
        }
    }
</script>
@endsection