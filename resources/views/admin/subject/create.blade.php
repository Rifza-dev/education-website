@extends('admin.layout.app')
@section('title', 'Add New Subject')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-bold text-sky-900 mb-4">Add New Class</h2>

        <form method="POST" action="{{ route('admin.subject.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block font-semibold text-gray-700">SubjectName</label>
                <input type="text" name="subject_name" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block font-semibold text-gray-700">ClassName</label>
                <input type="text" name="class_name" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="flex justify-between">
                <a href="{{ route('admin.subjects') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">Cancel</a>

                <button type="submit" class="bg-sky-900 text-white px-4 py-2 rounded hover:bg-sky-800">Save</button>
            </div>
        </form>
    </div>
@endsection

