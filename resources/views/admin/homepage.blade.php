@extends('admin.layout.app')

@section('title', 'Home')

@section('content')
    <div class="flex items-center justify-center min-h-[87vh] bg-gradient-to-br from-sky-100 via-white to-sky-50 relative overflow-hidden">
        <!-- Decorative background shapes -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-sky-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-72 h-72 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-pulse delay-300"></div>

        <div class="relative text-center space-y-6 p-6 sm:p-10 bg-white/70 backdrop-blur-md rounded-2xl shadow-2xl max-w-2xl">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-sky-900 leading-tight">
                🎉 Welcome to Your Admin Dashboard
            </h1>
            <p class="text-lg sm:text-xl text-gray-700">
                Manage your users, classes, and settings all in one place — with a clean and intuitive interface.
            </p>

            <div class="flex justify-center gap-4 mt-6">
                <a href="{{ route('admin.getStarted') }}"
                   class="bg-sky-900 text-white px-6 py-3 rounded-lg shadow-md hover:bg-sky-800 transition transform hover:scale-105">
                    🚀 Get Started
                </a>
                <a href="{{ route('admin.users') }}"
                   class="bg-white border border-sky-800 text-sky-900 px-6 py-3 rounded-lg shadow-sm hover:bg-sky-50 transition transform hover:scale-105">
                    👥 View Users
                </a>
            </div>
        </div>
    </div>
@endsection
