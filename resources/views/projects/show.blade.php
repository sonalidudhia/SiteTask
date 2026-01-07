@extends('layouts.app')

@section('title', $project->name)

@section('content')
@if (auth()->user()->is_admin)
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">SiteTask Admin</h1>
            <a href="{{ route('projects.index') }}" class="text-gray-400 text-sm hover:text-white">← Back to Projects</a>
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
@else
<nav class="bg-blue-600 text-white shadow sticky top-0">
    <div class="px-4 py-3 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold">SiteTask</h1>
            <a href="{{ route('dashboard') }}" class="text-blue-100 text-xs hover:text-white">← Back to My Tasks</a>
        </div>
        <div class="flex items-center space-x-2">
            <span class="text-sm truncate">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm font-medium transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
@endif

<div class="max-w-4xl mx-auto px-6 py-8">
    @if (session('success'))
    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded text-green-700">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-lg shadow p-8">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">{{ $project->name }}</h2>
                <p class="text-gray-600 text-sm mt-1">Created {{ $project->created_at->format('M d, Y \a\t H:i') }}</p>
                @if (auth()->user()->isObserver())
                <p class="text-amber-600 text-sm font-medium mt-2">View-only access</p>
                @endif
            </div>
            @if (auth()->user()->is_admin)
            <div class="flex gap-2">
                <a
                    href="{{ route('projects.edit', $project) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium transition">
                    Edit
                </a>
                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium transition">
                        Delete
                    </button>
                </form>
            </div>
            @endif
        </div>

        @if ($project->description)
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Description</h3>
            <p class="text-gray-700 whitespace-pre-wrap">{{ $project->description }}</p>
        </div>
        @else
        <p class="text-gray-500 italic mt-6">No description provided</p>
        @endif

        <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Project Tasks</h3>
                @if (auth()->user()->is_admin)
                <a href="{{ route('tasks.create', $project) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-medium transition">
                    + Add Task
                </a>
                @endif
            </div>

            @if ($project->tasks->isEmpty())
            <p class="text-gray-600">No tasks yet</p>
            @else
            @php
            $pendingTasks = $project->tasks->filter(fn($t) => $t->status === 'pending')->sortBy('due_date');
            $completedTasks = $project->tasks->filter(fn($t) => $t->status === 'completed')->sortByDesc('updated_at');
            @endphp

            {{-- Task Tabs --}}
            <div class="flex gap-2 mb-6 border-b border-gray-200">
                <button onclick="switchAdminTab('pending')" id="tab-pending-admin" class="tab-button px-4 py-3 font-medium text-sm border-b-2 border-blue-600 text-blue-600 transition">
                    Pending <span class="ml-1 bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs">{{ $pendingTasks->count() }}</span>
                </button>
                <button onclick="switchAdminTab('completed')" id="tab-completed-admin" class="tab-button px-4 py-3 font-medium text-sm border-b-2 border-transparent text-gray-600 hover:text-gray-900 transition">
                    Completed <span class="ml-1 bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full text-xs">{{ $completedTasks->count() }}</span>
                </button>
            </div>

            {{-- Pending Tasks Tab --}}
            <div id="pending-content-admin" class="tab-content-admin">
                @if ($pendingTasks->isEmpty())
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <p class="text-gray-500 text-sm mb-2">No pending tasks</p>
                    <p class="text-gray-400 text-xs">All tasks are completed or cancelled</p>
                </div>
                @else
                <div class="space-y-4">
                    @foreach ($pendingTasks as $task)
                    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-400">
                        <div class="mb-3">
                            <a href="{{ route('tasks.show', $task) }}" class="font-medium text-gray-900 hover:text-blue-600 block mb-1">
                                {{ $task->title }}
                            </a>
                            <p class="text-xs text-gray-600">
                                Assigned to: <strong>{{ $task->user->name }}</strong>
                            </p>
                            @if ($task->due_date)
                            <p class="text-xs text-gray-600 mt-1">
                                Due: <strong>{{ $task->due_date->format('M d, Y') }}</strong>
                            </p>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('tasks.edit', $task) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition text-center">
                                Edit
                            </a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded text-xs font-medium transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Completed Tasks Tab --}}
            <div id="completed-content-admin" class="tab-content-admin hidden">
                @if ($completedTasks->isEmpty())
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <p class="text-gray-500 text-sm mb-2">No completed tasks yet</p>
                    <p class="text-gray-400 text-xs">Completed tasks will appear here</p>
                </div>
                @else
                <div class="space-y-4">
                    @foreach ($completedTasks as $task)
                    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-400 opacity-75">
                        <div class="mb-3">
                            <a href="{{ route('tasks.show', $task) }}" class="font-medium text-gray-900 hover:text-blue-600 block mb-1 line-through">
                                {{ $task->title }}
                            </a>
                            <p class="text-xs text-gray-600">
                                Assigned to: <strong>{{ $task->user->name }}</strong>
                            </p>
                            @if ($task->due_date)
                            <p class="text-xs text-gray-600 mt-1">
                                Due: <strong>{{ $task->due_date->format('M d, Y') }}</strong>
                            </p>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('tasks.edit', $task) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition text-center">
                                Edit
                            </a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded text-xs font-medium transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

<script>
    function switchAdminTab(tab) {
        // Hide all tabs
        document.getElementById('pending-content-admin').classList.add('hidden');
        document.getElementById('completed-content-admin').classList.add('hidden');

        // Show selected tab
        document.getElementById(tab + '-content-admin').classList.remove('hidden');

        // Update tab styles
        document.getElementById('tab-pending-admin').classList.remove('border-blue-600', 'text-blue-600');
        document.getElementById('tab-pending-admin').classList.add('border-transparent', 'text-gray-600', 'hover:text-gray-900');

        document.getElementById('tab-completed-admin').classList.remove('border-blue-600', 'text-blue-600');
        document.getElementById('tab-completed-admin').classList.add('border-transparent', 'text-gray-600', 'hover:text-gray-900');

        // Highlight active tab
        if (tab === 'pending') {
            document.getElementById('tab-pending-admin').classList.remove('border-transparent', 'text-gray-600', 'hover:text-gray-900');
            document.getElementById('tab-pending-admin').classList.add('border-blue-600', 'text-blue-600');
        } else if (tab === 'completed') {
            document.getElementById('tab-completed-admin').classList.remove('border-transparent', 'text-gray-600', 'hover:text-gray-900');
            document.getElementById('tab-completed-admin').classList.add('border-blue-600', 'text-blue-600');
        }
    }
</script>
@endsection