@extends('admin.layout.app')

@section('title', 'All Schools')

@section('content')
    <div class="min-h-[830px] max-h-[calc(100vh-190px)] w-full mx-auto bg-white rounded-2xl shadow-md p-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3 border-b border-gray-200 pb-3">
            <h2 class="text-2xl font-semibold text-sky-900 tracking-wide">All Schools</h2>
        </div>

        <div class="overflow-x-auto bg-gray-50 rounded-lg border border-gray-200">
            <table class="min-w-full text-sm text-gray-700">
                <thead class="bg-sky-100 text-sky-900 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-6 py-4 text-left">Name</th>
                    <th class="px-6 py-4 text-left">Status</th>
                    <th class="px-6 py-4 text-left">Created At</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                @forelse($schools as $school)
                    <tr class="hover:bg-sky-50 transition-colors duration-150">
                        <td class="px-6 py-4 font-medium">{{ $school->name }}</td>
                        <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs rounded-full
                                    {{ $school->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($school->status) }}
                                </span>
                        </td>
                        <td class="px-6 py-4">{{ $school->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <form action="{{ route('schools.destroy', $school->id) }}" method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this school?')">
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
                        <td colspan="4" class="text-center py-8 text-gray-500">No schools found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
