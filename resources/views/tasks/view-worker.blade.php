@extends('layouts.app')

@section('title', $task->title)

@section('content')
<nav class="bg-blue-600 text-white shadow sticky top-0">
    <div class="px-4 py-3 flex justify-between items-center">
        <h1 class="text-xl font-bold">SiteTask</h1>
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
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('dashboard') }}" class="text-white bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-sm font-medium transition inline-flex items-center gap-1">← Back to Dashboard</a>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
            @if ($task->status === 'pending') bg-yellow-100 text-yellow-800
            @elseif ($task->status === 'completed') bg-green-100 text-green-800
            @else bg-red-100 text-red-800
            @endif">
            {{ ucfirst($task->status) }}
        </span>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="mb-6 border-b pb-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $task->title }}</h1>
            <p class="text-gray-600">Project: <strong>{{ $task->project->name }}</strong></p>
        </div>

        <div class="space-y-6 mb-8">
            <div>
                <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-3">Task Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-gray-600 text-sm">Project</p>
                        <p class="font-medium text-gray-900">{{ $task->project->name }}</p>
                    </div>

                    @if ($task->due_date)
                    <div>
                        <p class="text-gray-600 text-sm">Due Date</p>
                        <p class="font-medium text-gray-900">
                            {{ $task->due_date->format('M d, Y') }}
                            @if ($task->due_date->isPast() && $task->status !== 'completed')
                            <span class="ml-2 text-xs bg-red-100 text-red-700 px-2 py-1 rounded">Overdue</span>
                            @elseif ($task->due_date->diffInDays(now()) <= 3 && $task->due_date->isFuture())
                                <span class="ml-2 text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Due Soon</span>
                                @endif
                        </p>
                    </div>
                    @endif

                    <div>
                        <p class="text-gray-600 text-sm">Status</p>
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium mt-1
                            @if ($task->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif ($task->status === 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($task->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        @if ($task->description)
        <div class="mb-6 pb-6 border-b">
            <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-2">Description</h3>
            <p class="text-gray-700 leading-relaxed whitespace-pre-wrap text-sm">{{ $task->description }}</p>
        </div>
        @endif

        {{-- Attachments Section --}}
        <div class="mb-6 pb-6 border-b">
            <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-4">Photos</h3>

            {{-- Uploaded Images Display --}}
            @if ($task->attachments->isNotEmpty())
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-4">
                @foreach ($task->attachments as $attachment)
                <div class="relative group">
                    <img src="{{ Storage::url($attachment->file_path) }}" alt="{{ $attachment->original_name }}" class="w-full h-32 object-cover rounded-lg border border-gray-200">
                    @if ($task->status !== 'completed')
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 rounded-lg transition flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <form action="{{ route('attachments.destroy', $attachment) }}" method="POST" onsubmit="return confirm('Delete this photo?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-xs font-medium transition">
                                Delete
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            {{-- Completion Form with Photo Upload --}}
            @if ($task->status !== 'completed')
            <form action="{{ route('tasks.mark-complete', $task) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-blue-400 transition cursor-pointer mb-4">
                    <input type="file" name="attachments[]" multiple accept="image/jpeg,image/jpg,image/png" id="photo-input" class="hidden">
                    <label for="photo-input" class="cursor-pointer block text-center">
                        <p class="text-gray-600 text-sm font-medium">📷 Click to add final photos (optional)</p>
                        <p class="text-gray-400 text-xs mt-1">JPG, JPEG, PNG up to 5MB each - can add multiple</p>
                    </label>
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded font-medium transition text-base">
                    ✓ Mark Task Complete
                </button>
            </form>
            @elseif ($task->attachments->isEmpty())
            <p class="text-gray-500 text-sm italic">No photos attached</p>
            @endif
        </div>

        {{-- Action Button --}}
        @if ($task->status === 'completed')
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
            <p class="text-green-700 font-medium">✓ Task Completed!</p>
            <p class="text-green-600 text-sm mt-1">All photos have been saved with this task.</p>
        </div>
        @endif
    </div>
</div>
@endsection