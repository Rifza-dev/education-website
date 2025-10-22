@extends('app.layouts')

@section('title', 'Edit School')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold text-sky-900 mb-4">Edit School</h2>

        <form action="{{ route('schools.update', $school->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sky-900 font-semibold mb-1">School Name</label>
                <input type="text" name="name" class="w-full border border-sky-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" value="{{ old('name', $school->name) }}" required>
                @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sky-900 font-semibold mb-1">Email</label>
                <input type="email" name="email" class="w-full border border-sky-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" value="{{ old('email', $school->email) }}" required>
                @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('schools.index') }}" class="text-sm text-gray-600 hover:underline">← Back</a>
                <button type="submit" class="bg-sky-900 hover:bg-sky-800 text-white px-5 py-2 rounded">Update</button>
            </div>
        </form>
    </div>
@endsection
