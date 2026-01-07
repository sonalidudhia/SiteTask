@extends('layouts.app')

@section('title', $task->title)

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">{{ $task->title }}</h1>
            <div class="flex gap-2 mt-1">
                <a href="{{ route('observer.projects.show', $task->project) }}" class="text-gray-400 text-sm hover:text-white">← Back to Project</a>
                <span class="text-gray-500 text-sm">|</span>
                <a href="{{ route('observer.tasks.index') }}" class="text-gray-400 text-sm hover:text-white">← Back to All Tasks</a>
            </div>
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

<div class="max-w-4xl mx-auto px-6 py-8">
    <div class="bg-white rounded-lg shadow p-8 mb-8">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ $task->title }}</h2>
                <p class="text-gray-600">Project: <strong>{{ $task->project->name }}</strong></p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-4 py-2 rounded-full text-sm font-medium 
                    @if($task->status === 'completed') bg-green-100 text-green-800
                    @elseif($task->status === 'in_progress') bg-yellow-100 text-yellow-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </span>
                @if(auth()->user()->canEditTasks())
                <a href="{{ route('observer.tasks.edit', $task) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-medium transition">
                    Edit Task
                </a>
                @endif
            </div>
        </div>

        <div class="border-t border-gray-200 pt-6">
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <p class="text-gray-600 text-sm">Assigned To</p>
                    <p class="font-semibold text-gray-800">{{ $task->user?->name ?? 'Unassigned' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Due Date</p>
                    <p class="font-semibold text-gray-800">{{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Created</p>
                    <p class="font-semibold text-gray-800">{{ $task->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Last Updated</p>
                    <p class="font-semibold text-gray-800">{{ $task->updated_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Description</h3>
            <p class="text-gray-600 whitespace-pre-line">{{ $task->description ?? 'No description provided' }}</p>
        </div>
    </div>

    @if ($attachments->count() > 0)
    <div class="bg-white rounded-lg shadow p-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Attachments</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($attachments as $attachment)
            <div class="relative group">
                <img src="{{ Storage::url($attachment->file_path) }}" alt="{{ $attachment->original_name }}" class="w-full h-40 object-cover rounded-lg border border-gray-200">
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection