@extends('admin.layout.app')

@section('title', 'School Management')

@section('content')
<!-- Main Content -->
<main class="min-h-screen transition-all duration-300">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-xl font-bold text-sky-900 mb-4">Admin Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('schools.index') }}"
               class="bg-sky-100 text-sky-800 p-4 rounded shadow hover:bg-sky-200">
                School Management
            </a>
            <a href="{{ route('admin.users') }}"
               class="bg-sky-100 text-sky-800 p-4 rounded shadow hover:bg-sky-200">
                User Management
            </a>
        </div>
    </div>
</main>

@endsection
