@extends('layouts.app')

@section('title', 'Observer Login')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-600 to-green-700 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg shadow-xl overflow-hidden">
            {{-- Header --}}
            <div class="bg-green-600 text-white px-6 py-8 text-center">
                <h1 class="text-3xl font-bold">SiteTask</h1>
                <p class="text-green-100 mt-1">Observer Login</p>
            </div>

            {{-- Content --}}
            <div class="px-6 py-8">
                @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('observer.login.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                        <input
                            type="text"
                            name="username"
                            id="username"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-600 focus:border-transparent">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-600 focus:border-transparent">
                    </div>

                    <div class="flex items-center">
                        <input
                            type="checkbox"
                            name="remember"
                            id="remember"
                            class="h-4 w-4 text-green-600 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-700">
                            Remember me
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        Login as Observer
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600 mb-3">
                        Forgot your credentials? Contact your manager.
                    </p>
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-800">
                        ← Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection