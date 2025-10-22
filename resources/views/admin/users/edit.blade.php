@extends('admin.layout.app')

@section('title', 'Edit User')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold text-sky-900 mb-4">Edit User</h2>

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sky-900 font-semibold mb-1">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                       class="w-full border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring focus:ring-sky-200" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sky-900 font-semibold mb-1">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                       class="w-full border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring focus:ring-sky-200" required>
            </div>

            <div class="mb-4">
                <label for="role" class="block text-sky-900 font-semibold mb-1">Role</label>
                <select name="role_id" id="role"
                        class="w-full border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring focus:ring-sky-200" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sky-900 font-semibold mb-1">Password (optional)</label>
                <input type="password" name="password" id="password"
                       class="w-full border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring focus:ring-sky-200">
                <p class="text-sm text-gray-500 mt-1">Leave blank if you don't want to change the password.</p>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('admin.users') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">Cancel</a>

                <button type="submit"
                        class="bg-sky-900 text-white px-4 py-2 rounded-md hover:bg-sky-800">Update</button>
            </div>
        </form>
    </div>
@endsection
