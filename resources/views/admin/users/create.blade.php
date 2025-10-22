@extends('admin.layout.app')
@section('title', 'Add New User')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-bold text-sky-900 mb-4">Add New User</h2>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block font-semibold text-gray-700">Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block font-semibold text-gray-700">Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block font-semibold text-gray-700">Password</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block font-semibold text-gray-700">Role</label>
                <input type="text" name="role" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-sky-900 text-white px-4 py-2 rounded hover:bg-sky-800">Save</button>
            </div>
        </form>
    </div>
@endsection
