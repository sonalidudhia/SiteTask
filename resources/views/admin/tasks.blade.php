@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold hover:text-gray-300 transition">SiteTask Admin</a>
            <a href="{{ route('admin.dashboard') }}" class="text-gray-400 text-sm hover:text-white">← Back to Dashboard</a>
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
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">All Tasks</h2>
        <p class="text-gray-600 text-sm mt-1">View and manage tasks across all your projects</p>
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
            <p class="text-gray-400 text-xs">All tasks are completed or cancelled</p>
        </div>
        @else
        <div class="space-y-6">
            @foreach ($pendingTasks->groupBy('project_id') as $projectId => $projectTasks)
            @php
            $project = $projectTasks->first()->project;
            @endphp
            <div class="bg-white rounded-lg shadow overflow-hidden">
                {{-- Project Header --}}
                <div class="bg-yellow-50 px-6 py-4 border-b border-yellow-200">
                    <h3 class="font-bold text-gray-800 text-lg">{{ $project->name }}</h3>
                    <p class="text-xs text-gray-600 mt-1">{{ $projectTasks->count() }} pending task{{ $projectTasks->count() !== 1 ? 's' : '' }}</p>
                </div>

                {{-- Tasks List --}}
                <div class="divide-y divide-gray-200">
                    @foreach ($projectTasks as $task)
                    <div class="p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900 mb-2">{{ $task->title }}</h4>
                                <div class="flex items-center gap-3 flex-wrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                    <span class="text-xs text-gray-600">
                                        Assigned to: <strong>{{ $task->user->name }}</strong>
                                    </span>
                                    @if ($task->due_date)
                                    <span class="text-xs text-gray-600">
                                        Due: <strong>{{ $task->due_date->format('M d, Y') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex gap-2 items-stretch">
                                <a href="{{ route('admin.tasks.show', $task) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition">
                                    View
                                </a>
                                <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition">
                                    Edit
                                </a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline" onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded text-xs font-medium transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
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
        <div class="space-y-6">
            @foreach ($completedTasks->groupBy('project_id') as $projectId => $projectTasks)
            @php
            $project = $projectTasks->first()->project;
            @endphp
            <div class="bg-white rounded-lg shadow overflow-hidden">
                {{-- Project Header --}}
                <div class="bg-green-50 px-6 py-4 border-b border-green-200">
                    <h3 class="font-bold text-gray-800 text-lg">{{ $project->name }}</h3>
                    <p class="text-xs text-gray-600 mt-1">{{ $projectTasks->count() }} completed task{{ $projectTasks->count() !== 1 ? 's' : '' }}</p>
                </div>

                {{-- Tasks List --}}
                <div class="divide-y divide-gray-200 opacity-75">
                    @foreach ($projectTasks as $task)
                    <div class="p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900 mb-2 line-through">{{ $task->title }}</h4>
                                <div class="flex items-center gap-3 flex-wrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                    <span class="text-xs text-gray-600">
                                        Assigned to: <strong>{{ $task->user->name }}</strong>
                                    </span>
                                    @if ($task->due_date)
                                    <span class="text-xs text-gray-600">
                                        Due: <strong>{{ $task->due_date->format('M d, Y') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex gap-2 items-stretch">
                                <a href="{{ route('admin.tasks.show', $task) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition">
                                    View
                                </a>
                                <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition">
                                    Edit
                                </a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline" onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded text-xs font-medium transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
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