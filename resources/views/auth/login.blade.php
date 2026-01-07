@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg shadow-xl overflow-hidden">
            {{-- Header --}}
            <div class="bg-blue-600 text-white px-6 py-8 text-center">
                <h1 class="text-3xl font-bold">SiteTask</h1>
                <p class="text-blue-100 mt-1">Project & Task Management</p>
            </div>

            {{-- Content --}}
            <div class="px-6 py-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Choose Login Type</h2>

                <div class="space-y-4">
                    {{-- Admin Login --}}
                    <a href="{{ route('admin.login') }}" class="block p-4 border-2 border-blue-200 rounded-lg hover:border-blue-600 hover:bg-blue-50 transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xl font-bold group-hover:bg-blue-600 group-hover:text-white transition">
                                👨‍💼
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Admin Login</h3>
                                <p class="text-sm text-gray-600">Manage projects and workers</p>
                            </div>
                        </div>
                    </a>

                    {{-- Worker Login --}}
                    <a href="{{ route('worker.login') }}" class="block p-4 border-2 border-green-200 rounded-lg hover:border-green-600 hover:bg-green-50 transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center text-xl font-bold group-hover:bg-green-600 group-hover:text-white transition">
                                👷
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Worker Login</h3>
                                <p class="text-sm text-gray-600">View and complete assigned tasks</p>
                            </div>
                        </div>
                    </a>

                    {{-- Observer Login --}}
                    <a href="{{ route('observer.login') }}" class="block p-4 border-2 border-purple-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center text-xl font-bold group-hover:bg-purple-600 group-hover:text-white transition">
                                👁️
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Observer Login</h3>
                                <p class="text-sm text-gray-600">View all projects and tasks</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection