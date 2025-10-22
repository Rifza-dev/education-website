@extends('admin.layout.app')

@section('title', 'All Tests')

@section('content')
    <div class="min-h-[830px] w-full mx-auto bg-white rounded-2xl shadow-md p-6 sm:p-8 overflow-hidden">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3 border-b border-gray-200 pb-3">
            <h2 class="text-xl sm:text-2xl font-semibold text-sky-900 tracking-wide">All Users</h2>
            <a href="{{ route('users.create') }}"
               class="bg-sky-100 hover:bg-sky-800 text-sky-900 hover:text-white text-sm font-medium px-4 sm:px-5 py-2 rounded-lg transition-all duration-200 w-full sm:w-auto text-center">
                + Add New User
            </a>
        </div>

        <!-- Table Container with Scroll -->
        <div class="bg-gray-50 rounded-lg border border-gray-200 overflow-hidden">
            <div class="overflow-y-auto max-h-[45rem] sm:max-h-[45rem]">
                <table class="min-w-full text-sm text-gray-700">
                    <thead class="bg-sky-100 text-sky-900 uppercase text-xs font-semibold sticky top-0 z-10">
                    <tr>
                        <th class="px-4 sm:px-6 py-4 text-left">Name</th>
                        <th class="px-4 sm:px-6 py-4 text-left">Email</th>
                        <th class="px-4 sm:px-6 py-4 text-left">Role At</th>
                        <th class="px-4 sm:px-6 py-4 text-left">Created At</th>
                        <th class="px-4 sm:px-6 py-4 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($users as $user)
                        <tr class="hover:bg-sky-50 transition-colors duration-150">
                            <td class="px-4 sm:px-6 py-4 font-medium break-words">{{ $user->name }}</td>
                            <td class="px-4 sm:px-6 py-4 break-words">{{ $user->email}}</td>
                            <td class="px-4 sm:px-6 py-4">
                                <span class="px-3 py-1 text-xs rounded-full
                                    {{ $user->role->name === 'Admin' ? 'bg-sky-100 text-sky-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $user->role->name }}
                                </span>
                            </td>
                            <td class="px-4 sm:px-6 py-4">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 sm:px-6 py-4 text-right space-x-2 sm:space-x-3">
                                <a href="#"
                                   class="inline-block text-sky-700 hover:text-sky-900 font-medium transition">
                                    Edit
                                </a>
                                <form action="{{route('admin.user.delete', $user->id)}}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-medium transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-gray-500">No user found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
