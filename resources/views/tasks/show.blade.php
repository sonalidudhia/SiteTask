@extends('layouts.app')

@section('title', $task->title)

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">SiteTask Admin</h1>
            <a href="{{ route('projects.show', $task->project) }}" class="text-gray-400 text-sm hover:text-white">← Back to Project</a>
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
    <div class="bg-white rounded-lg shadow p-8">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">{{ $task->title }}</h2>
                <p class="text-gray-600 text-sm mt-1">Project: <strong>{{ $task->project->name }}</strong></p>
            </div>
            <div class="flex gap-2">
                <a
                    href="{{ route('tasks.edit', $task) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium transition">
                    Edit
                </a>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Status</p>
                <p class="text-lg font-semibold text-gray-900 capitalize">{{ $task->status }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Assigned to</p>
                <p class="text-lg font-semibold text-gray-900">{{ $task->user->name }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Due Date</p>
                <p class="text-lg font-semibold text-gray-900">
                    @if ($task->due_date)
                    {{ $task->due_date->format('M d, Y') }}
                    @else
                    <span class="text-gray-400">Not set</span>
                    @endif
                </p>
            </div>
        </div>

        @if ($task->description)
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Description</h3>
            <p class="text-gray-700 whitespace-pre-wrap">{{ $task->description }}</p>
        </div>
        @endif

        {{-- Attachments Section --}}
        <div class="mt-6 pt-6 border-t border-gray-200">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Photos</h3>

            {{-- Uploaded Images Display --}}
            @if ($task->attachments->isNotEmpty())
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                @foreach ($task->attachments as $attachment)
                <div class="relative group">
                    <img src="{{ Storage::url($attachment->file_path) }}" alt="{{ $attachment->original_name }}" class="w-full h-40 object-cover rounded-lg border border-gray-200">
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-sm italic">No photos attached</p>
            @endif
        </div>

        <div class="mt-6 pt-6 border-t border-gray-200 text-sm text-gray-600">
            <p>Created {{ $task->created_at->format('M d, Y \a\t H:i') }}</p>
            @if ($task->updated_at->ne($task->created_at))
            <p>Last updated {{ $task->updated_at->format('M d, Y \a\t H:i') }}</p>
            @endif
        </div>
    </div>
</div>
@endsection