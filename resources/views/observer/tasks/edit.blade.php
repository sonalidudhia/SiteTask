@extends('layouts.app')

@section('title', 'Edit Task - ' . $task->title)

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Edit Task</h1>
            <a href="{{ route('observer.tasks.show', $task) }}" class="text-gray-400 text-sm hover:text-white">← Back to Task</a>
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
        <h2 class="text-3xl font-bold text-gray-800 mb-6">{{ $task->title }}</h2>

        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-red-700">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('observer.tasks.update', $task) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Task Title *
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $task->title) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                    required>
                @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Task Description
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">{{ old('description', $task->description) }}</textarea>
                @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-2">
                    Assigned Worker
                </label>
                <select
                    id="assigned_to"
                    name="assigned_to"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">-- Unassigned --</option>
                    @foreach ($workers as $worker)
                    <option value="{{ $worker->id }}" @if(old('assigned_to', $task->user_id) == $worker->id) selected @endif>
                        {{ $worker->name }}
                    </option>
                    @endforeach
                </select>
                @error('assigned_to')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <p class="text-sm text-green-800">
                    <strong>Note:</strong> You can edit the task title, description, and reassign the worker. You cannot delete the task, complete it, or change its status. Only workers (not other observers) can be assigned.
                </p>
            </div>

            <div class="flex gap-4">
                <button
                    type="submit"
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-medium transition">
                    Save Changes
                </button>
                <a href="{{ route('observer.tasks.show', $task) }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded font-medium transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection