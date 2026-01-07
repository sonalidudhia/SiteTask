@extends('layouts.app')

@section('title', 'Edit - ' . $task->title)

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">SiteTask Admin</h1>
            <a href="{{ route('tasks.show', $task) }}" class="text-gray-400 text-sm hover:text-white">← Back to Task</a>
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

<div class="max-w-2xl mx-auto px-6 py-8">
    <h2 class="text-3xl font-bold text-gray-800 mb-2">Edit Task</h2>
    <p class="text-gray-600 mb-8">Project: <strong>{{ $task->project->name }}</strong></p>

    @if ($errors->any())
    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-red-700">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
            <li class="text-sm">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('tasks.update', $task) }}" method="POST" class="bg-white rounded-lg shadow p-8 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Task Title</label>
            <input
                type="text"
                name="title"
                id="title"
                value="{{ old('title', $task->title) }}"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
            <textarea
                name="description"
                id="description"
                rows="4"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $task->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select
                    name="status"
                    id="status"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>
                    <option value="completed" {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>
                    <option value="cancelled" {{ old('status', $task->status) === 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>
                </select>
            </div>

            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">Assign to Worker</label>
                <select
                    name="user_id"
                    id="user_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($workers as $worker)
                    <option value="{{ $worker->id }}" {{ old('user_id', $task->user_id) == $worker->id ? 'selected' : '' }}>
                        {{ $worker->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">Due Date (Optional)</label>
            <input
                type="date"
                name="due_date"
                id="due_date"
                value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div class="flex gap-4">
            <button
                type="submit"
                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                Update Task
            </button>
            <a
                href="{{ route('tasks.show', $task) }}"
                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection