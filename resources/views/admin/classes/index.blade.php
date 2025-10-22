@extends('admin.layout.app')

@section('title', 'All Classes')

@section('content')
    <div class="bg-white rounded-2xl shadow-md p-4 sm:p-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3 border-b border-gray-200 pb-3">
            <h2 class="text-2xl font-semibold text-sky-900 tracking-wide">All Classes</h2>
            @if(auth()->user()->role_id === 4)
                <a href="{{ route('class.create') }}"
                   class="bg-sky-100 hover:bg-sky-800 text-sky-900 hover:text-white text-sm font-medium px-5 py-2 rounded-lg transition-all duration-200">
                    + Add New Class
                </a>
            @endif
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-gray-700 border border-gray-200 rounded-lg">
                <thead class="bg-sky-100 text-sky-900 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left">Name</th>
                    <th class="px-4 sm:px-6 py-3 text-left">Color</th>
                    <th class="px-4 sm:px-6 py-3 text-left hidden md:table-cell">Created At</th>
                    <th class="px-4 sm:px-6 py-3 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                @forelse($classes as $class)
                    <tr class="hover:bg-sky-50 transition-colors duration-150">
                        <!-- Class Name -->
                        <td class="px-4 sm:px-6 py-4 font-medium whitespace-nowrap">
                            {{ $class->class_name }}
                        </td>

                        <!-- Color -->
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-2">
                                <span class="w-4 h-4 rounded-full border" style="background-color: {{ $class->color }}"></span>
                                <span class="hidden sm:inline">{{ $class->color }}</span>
                            </span>
                        </td>

                        <!-- Created At -->
                        <td class="px-4 sm:px-6 py-4 hidden md:table-cell whitespace-nowrap">
                            {{ $class->created_at->format('Y-m-d') }}
                        </td>

                        <!-- Actions -->
                        <td class="px-4 sm:px-6 py-4 text-right space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.class.edit', $class->id) }}"
                               class="inline-block text-sky-700 hover:text-sky-900 font-medium transition">
                                Edit
                            </a>

                            <form action="{{ route('admin.class.delete', $class->id) }}" method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this class?')">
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
                        <td colspan="4" class="text-center py-8 text-gray-500">No classes found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
