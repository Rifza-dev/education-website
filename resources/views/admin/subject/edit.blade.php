@extends('admin.layout.app')

@section('title', 'Edit Class')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold text-sky-900 mb-4">Edit User</h2>
        <form action="{{ route('admin.subject.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="block text-sky-900 font-semibold mb-1">SubjectName</label>
                <input type="text" name="name" id="name" value="{{ old('subject_name', $subject->name) }}"
                       class="w-full border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring focus:ring-sky-200" required>
            </div>
            <div class="mb-4">
                <label for="class_name" class="block text-sky-900 font-semibold mb-1">ClassName</label>
                <input type="text" name="class_name" id="name" value="{{ old('class_name', $subject->class->class_name) }}"
                       class="w-full border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring focus:ring-sky-200" required>
            </div>
            <div class="flex justify-between">
                <a href="{{ route('admin.subjects') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">Cancel</a>

                <button type="submit" class="bg-sky-900 text-white px-4 py-2 rounded-md hover:bg-sky-800">Update</button>
            </div>
        </form>
    </div>
@endsection
