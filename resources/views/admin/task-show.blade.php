<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $task->title }} - SiteTask</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-gray-800 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold hover:text-gray-300 transition">SiteTask Admin</a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Back button -->
        <a href="{{ route('admin.tasks') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to All Tasks
        </a>

        <!-- Task Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <!-- Task Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $task->title }}</h1>
                <div class="flex flex-wrap gap-4">
                    <div class="flex items-center">
                        <span class="text-gray-600">Project:</span>
                        <span class="ml-2 font-semibold text-gray-900">{{ $task->project->name }}</span>
                    </div>
                    <div class="flex items-center">
                        <span class="text-gray-600">Assigned to:</span>
                        <span class="ml-2 font-semibold text-gray-900">{{ $task->user->name ?? 'Unassigned' }}</span>
                    </div>
                    <div class="flex items-center">
                        <span class="text-gray-600">Status:</span>
                        <span class="ml-2 px-3 py-1 rounded-full text-sm font-semibold
                            {{ $task->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Task Details -->
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-3">Description</h2>
                <p class="text-gray-700 whitespace-pre-line">{{ $task->description ?? 'No description provided.' }}</p>
            </div>

            @if($task->due_date)
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-3">Due Date</h2>
                <p class="text-gray-700">{{ \Carbon\Carbon::parse($task->due_date)->format('F j, Y') }}</p>
            </div>
            @endif

            <!-- Task Attachments -->
            @if($task->attachments->count() > 0)
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Attachments</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($task->attachments as $attachment)
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        @if(str_starts_with($attachment->mime_type, 'image/'))
                        <div class="bg-gray-100">
                            <img src="{{ asset('storage/' . $attachment->file_path) }}" alt="{{ $attachment->original_name }}" class="w-full h-48 object-cover">
                        </div>
                        @else
                        <div class="bg-gray-100 h-48 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        @endif
                        <div class="p-3">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $attachment->original_name }}</p>
                            <p class="text-xs text-gray-600">{{ number_format($attachment->file_size / 1024, 1) }} KB</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="border-t border-gray-200 pt-6 flex gap-3">
                <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
                    Edit
                </a>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this task?')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>

</html>