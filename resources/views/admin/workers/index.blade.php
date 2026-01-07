@extends('layouts.app')

@section('title', 'Manage Workers')

@section('content')
<nav class="bg-gray-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">SiteTask Admin</h1>
            <a href="{{ route('admin.dashboard') }}" class="text-gray-400 text-sm hover:text-white">← Back to Dashboard</a>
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

<div class="max-w-6xl mx-auto px-6 py-8">
    @if (session('success'))
    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded text-green-700">
        {{ session('success') }}
    </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">My Users</h2>
        <a href="{{ route('admin.workers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium transition">
            + Add User
        </a>
    </div>

    @if ($workers->isEmpty())
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <p class="text-gray-500 mb-4">No users added yet</p>
        <a href="{{ route('admin.workers.create') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium transition">
            Add Your First User
        </a>
    </div>
    @else
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Username</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Type</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Phone</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Assigned Tasks</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($workers as $worker)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $worker->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 font-mono">{{ $worker->username }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2 py-1 rounded text-xs font-medium 
                            @if($worker->isObserver()) bg-green-100 text-green-800
                            @else bg-blue-100 text-blue-800
                            @endif">
                            {{ $worker->isObserver() ? 'Observer' : 'Worker' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $worker->phone_number }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $worker->tasks->count() }}</td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('admin.workers.show', $worker) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                            View
                        </a>
                        <a href="{{ route('admin.workers.edit', $worker) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                            Edit
                        </a>
                        <form action="{{ route('admin.workers.destroy', $worker) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 font-medium">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($workers->hasPages())
    <div class="mt-6">
        {{ $workers->links() }}
    </div>
    @endif
    @endif
</div>
@endsection