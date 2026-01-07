@extends('layouts.app')

@section('title', 'Worker Details')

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

<div class="max-w-4xl mx-auto px-6 py-8">
    @if (session('success'))
    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded text-green-700">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-lg shadow p-8">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">{{ $worker->name }}</h2>
                <p class="text-gray-600 text-sm mt-1">
                    @if($worker->isObserver())
                    Observer Account (Read-only access)
                    @else
                    Worker Account (Read-write access)
                    @endif
                </p>
            </div>
            <div class="flex gap-2">
                <a
                    href="{{ route('admin.workers.edit', $worker) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium transition">
                    Edit
                </a>
                <form action="{{ route('admin.workers.destroy', $worker) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        {{-- Worker Information --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Username</p>
                <p class="text-lg font-semibold text-gray-900 font-mono">{{ $worker->username }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">User Type</p>
                <span class="inline-block px-2 py-1 rounded text-sm font-medium 
                    @if($worker->isObserver()) bg-green-100 text-green-800
                    @else bg-blue-100 text-blue-800
                    @endif">
                    {{ $worker->isObserver() ? 'Observer' : 'Worker' }}
                </span>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Phone Number</p>
                <p class="text-lg font-semibold text-gray-900">{{ $worker->phone_number }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Email</p>
                <p class="text-lg font-semibold text-gray-900 break-all">{{ $worker->email }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Assigned Tasks</p>
                <p class="text-lg font-semibold text-gray-900">{{ $worker->tasks->count() }}</p>
            </div>
        </div>

        @if($worker->isObserver())
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <h3 class="font-semibold text-green-900 mb-3">Observer Permissions</h3>
            <div class="space-y-2">
                <div class="flex items-center text-sm text-green-800">
                    <span class="inline-block w-2 h-2 rounded-full @if($worker->observer_can_view_projects) bg-green-600 @else bg-gray-300 @endif mr-3"></span>
                    <span>View Projects & Tasks: <strong>@if($worker->observer_can_view_projects) ✓ Enabled @else ✗ Disabled @endif</strong></span>
                </div>
                <div class="flex items-center text-sm text-green-800">
                    <span class="inline-block w-2 h-2 rounded-full @if($worker->observer_can_edit_tasks) bg-green-600 @else bg-gray-300 @endif mr-3"></span>
                    <span>Edit Task Details: <strong>@if($worker->observer_can_edit_tasks) ✓ Enabled @else ✗ Disabled @endif</strong></span>
                </div>
            </div>
        </div>
        @endif

        {{-- Temporary Password Display (shown only after creation) --}}
        @if ($tempPassword)
        <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded">
            <h3 class="text-sm font-semibold text-yellow-800 mb-3">⚠️ Initial Login Credentials</h3>
            <div class="bg-white rounded p-3 mb-3 font-mono text-sm">
                <div class="mb-2">
                    <p class="text-gray-600">Username:</p>
                    <p class="text-gray-900 font-semibold">{{ $worker->username }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Temporary Password:</p>
                    <p class="text-gray-900 font-semibold">{{ $tempPassword }}</p>
                </div>
            </div>
            <p class="text-xs text-yellow-700 mb-2">
                <strong>Important:</strong> Share these credentials with the worker. They can change their password after first login.
            </p>
            <button onclick="copyCredentials()" class="text-sm bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded font-medium transition">
                Copy to Clipboard
            </button>
        </div>
        @endif

        {{-- Password Reset --}}
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Account Management</h3>
            <form action="{{ route('admin.workers.reset-password', $worker) }}" method="POST" class="inline" onsubmit="return confirm('Reset password? A new temporary password will be generated.')">
                @csrf
                <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded font-medium transition">
                    Reset Password
                </button>
            </form>
            <p class="text-sm text-gray-600 mt-2">Generate a new temporary password for this worker.</p>
        </div>
    </div>
</div>

<script>
    function copyCredentials() {
        const username = '{{ $worker->username }}';
        const password = '{{ $tempPassword }}';
        const text = `Username: ${username}\nTemporary Password: ${password}`;

        navigator.clipboard.writeText(text).then(() => {
            alert('Credentials copied to clipboard!');
        }).catch(() => {
            alert('Could not copy to clipboard');
        });
    }
</script>
@endsection