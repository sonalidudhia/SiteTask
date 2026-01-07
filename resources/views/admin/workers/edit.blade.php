@extends('layouts.app')

@section('title', 'Edit Worker')

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">SiteTask Admin</h1>
            <a href="{{ route('admin.workers.index') }}" class="text-gray-400 text-sm hover:text-white">← Back to Workers</a>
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
    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Edit User: {{ $worker->name }}</h2>

        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-red-700">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.workers.update', $worker) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Full Name *
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $worker->name) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required>
                @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">
                    Phone Number *
                </label>
                <input
                    type="tel"
                    id="phone_number"
                    name="phone_number"
                    value="{{ old('phone_number', $worker->phone_number) }}"
                    placeholder="+1 (555) 000-0000"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required>
                @error('phone_number')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                    User Type *
                </label>
                <select
                    id="role"
                    name="role"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                    onchange="toggleObserverPermissions()">
                    <option value="worker" @if(old('role', $worker->role) === 'worker') selected @endif>Worker (Read-write access)</option>
                    <option value="observer" @if(old('role', $worker->role) === 'observer') selected @endif>Observer (Read-only access)</option>
                </select>
                @error('role')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Observer Permissions Section --}}
            <div id="observer-permissions" style="display: none;" class="bg-green-50 border border-green-200 rounded-lg p-4 space-y-4">
                <h3 class="font-semibold text-green-900">Observer Permissions</h3>

                <div class="flex items-center space-x-3">
                    <input type="hidden" name="observer_can_view_projects" value="0">
                    <input
                        type="checkbox"
                        id="observer_can_view_projects"
                        name="observer_can_view_projects"
                        value="1"
                        @if(old('observer_can_view_projects', $worker->observer_can_view_projects)) checked @endif
                    class="w-4 h-4 text-green-600 border-gray-300 rounded">
                    <label for="observer_can_view_projects" class="text-sm font-medium text-gray-700">
                        <span class="font-semibold">View Projects & Tasks</span>
                        <p class="text-xs text-gray-600">Observer can view project list, details, and assigned tasks</p>
                    </label>
                </div>

                <div class="flex items-center space-x-3">
                    <input type="hidden" name="observer_can_edit_tasks" value="0">
                    <input
                        type="checkbox"
                        id="observer_can_edit_tasks"
                        name="observer_can_edit_tasks"
                        value="1"
                        @if(old('observer_can_edit_tasks', $worker->observer_can_edit_tasks)) checked @endif
                    class="w-4 h-4 text-green-600 border-gray-300 rounded">
                    <label for="observer_can_edit_tasks" class="text-sm font-medium text-gray-700">
                        <span class="font-semibold">Edit Task Details</span>
                        <p class="text-xs text-gray-600">Observer can edit task title, description, and assigned worker (cannot delete or complete tasks)</p>
                    </label>
                </div>

                <p class="text-xs text-green-700 italic border-t border-green-200 pt-3">
                    ⓘ Observers are safe by default. Enable specific permissions as needed.
                </p>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <p class="text-sm text-gray-700">
                    <strong>Username:</strong> <span class="font-mono">{{ $worker->username }}</span> (cannot be changed)
                </p>
            </div>

            <div class="flex gap-4">
                <button
                    type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium transition">
                    Save Changes
                </button>
                <a href="{{ route('admin.workers.show', $worker) }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded font-medium transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleObserverPermissions() {
        const role = document.getElementById('role').value;
        const permissionsSection = document.getElementById('observer-permissions');

        if (role === 'observer') {
            permissionsSection.style.display = 'block';
        } else {
            permissionsSection.style.display = 'none';
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleObserverPermissions();
    });
</script>
@endsection