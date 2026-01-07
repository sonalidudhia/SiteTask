@extends('layouts.app')

@section('title', 'Change Password')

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

<div class="max-w-2xl mx-auto px-6 py-8">
    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Change Password</h2>

        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.change-password.submit') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                    Current Password *
                </label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">
                    New Password * (minimum 8 characters)
                </label>
                <input
                    type="password"
                    id="new_password"
                    name="new_password"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm New Password *
                </label>
                <input
                    type="password"
                    id="new_password_confirmation"
                    name="new_password_confirmation"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-800">
                    <strong>Tip:</strong> Make sure your new password is strong and unique. You'll need to log in again after changing it.
                </p>
            </div>

            <div class="flex gap-4">
                <button
                    type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium transition">
                    Update Password
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded font-medium transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
