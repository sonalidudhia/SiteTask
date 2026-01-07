@extends('layouts.app')

@section('title', 'Worker Dashboard')

@section('content')
<nav class="bg-blue-600 text-white shadow sticky top-0">
    <div class="px-4 py-3 flex justify-between items-center">
        <a href="{{ route('worker.dashboard') }}" class="text-xl font-bold hover:text-blue-100 transition">SiteTask</a>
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

<div class="max-w-2xl mx-auto px-4 py-6">
    @if (session('success'))
    <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded text-green-700 text-sm">
        {{ session('success') }}
    </div>
    @endif

    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Welcome, {{ auth()->user()->name }}!</h2>
        <p class="text-gray-600 text-sm mt-1">Manage your assigned tasks</p>
    </div>

    {{-- Task Tabs --}}
    <div class="flex gap-2 mb-6 border-b border-gray-200">
        <button onclick="switchTab('pending')" id="tab-pending" class="tab-button px-4 py-3 font-medium text-sm border-b-2 border-blue-600 text-blue-600 transition">
            Pending <span class="ml-1 bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs">{{ $pendingCount }}</span>
        </button>
        <button onclick="switchTab('completed')" id="tab-completed" class="tab-button px-4 py-3 font-medium text-sm border-b-2 border-transparent text-gray-600 hover:text-gray-900 transition">
            Completed <span class="ml-1 bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full text-xs">{{ $completedCount }}</span>
        </button>
    </div>

    {{-- Pending Tasks Tab --}}
    <div id="pending-content" class="tab-content">
        @if ($pendingTasks->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-500 text-sm mb-2">🎉 No pending tasks!</p>
            <p class="text-gray-400 text-xs">Great job! Check back for new assignments.</p>
        </div>
        @else
        <div class="space-y-4">
            @foreach ($pendingTasks->groupBy('project_id') as $projectId => $projectTasks)
            @php
            $project = $projectTasks->first()->project;
            @endphp
            @foreach ($projectTasks as $task)
            <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-400">
                <div class="mb-3">
                    <h4 class="font-medium text-gray-900 text-sm mb-1">{{ $task->title }}</h4>
                </div>
                @if ($task->due_date)
                <div class="text-xs text-gray-600 mb-3">
                    Due: <strong>{{ $task->due_date->format('M d, Y') }}</strong>
                </div>
                @endif
                <div class="flex gap-2">
                    <a href="{{ route('tasks.view-as-worker', $task) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition text-center">
                        View & Complete
                    </a>
                </div>
            </div>
            @endforeach
            @endforeach
        </div>
        @endif
    </div>

    {{-- Completed Tasks Tab --}}
    <div id="completed-content" class="tab-content hidden">
        @if ($completedTasks->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-500 text-sm mb-2">No completed tasks yet</p>
            <p class="text-gray-400 text-xs">Complete tasks to see them here.</p>
        </div>
        @else
        <div class="space-y-4">
            @foreach ($completedTasks->groupBy('project_id') as $projectId => $projectTasks)
            @php
            $project = $projectTasks->first()->project;
            @endphp
            @foreach ($projectTasks as $task)
            <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-400 opacity-75">
                <div class="mb-3">
                    <h4 class="font-medium text-gray-900 text-sm mb-1">{{ $task->title }}</h4>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('tasks.view-as-worker', $task) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition text-center">
                        View Details
                    </a>
                    <div class="flex-1 bg-green-50 text-green-700 px-3 py-2 rounded text-xs font-medium text-center border border-green-200">
                        ✓ Completed
                    </div>
                </div>
            </div>
            @endforeach
            @endforeach
        </div>
        @endif
    </div>

    <div class="mt-8 bg-blue-50 rounded-lg p-4">
        <p class="text-sm text-gray-700">
            <strong>Tip:</strong> Click "View Task" to see details and photos, or "Complete" to finish pending tasks.
        </p>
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