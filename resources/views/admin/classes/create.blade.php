@extends('admin.layout.app')
@section('title', 'Add New Class')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-bold text-sky-900 mb-4">Add New Class</h2>

        <form method="POST" action="{{ route('admin.class.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block font-semibold text-gray-700">Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="flex justify-between">
                <a href="{{ route('admin.classes') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">Cancel</a>

                <button type="submit" class="bg-sky-900 text-white px-4 py-2 rounded hover:bg-sky-800">Save</button>
            </div>
        </form>
    </div>
@endsection
