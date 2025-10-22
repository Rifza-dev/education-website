@extends('app.layouts')

@section('title', 'Admin Login')

@section('content')
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-center text-2xl">
            {{ session('error') }}
        </div>
    @endif
    <div class=" flex items-center justify-center bg-gray-100 px-6 ">
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-10">
            <h2 class="text-2xl font-bold text-sky-900 text-center mb-6 ">Admin Login</h2>

            <form method="POST" action="{{route('admin.login')}}" class="space-y-4 px-4 ">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-sky-900">Email</label>
                    <input type="email" name="email" id="email" required
                           class="w-full mt-1 px-3 py-2 border border-sky-300 rounded-md shadow-sm focus:ring-sky-500 focus:border-sky-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-sky-900">Password</label>
                    <input type="password" name="password" id="password" required
                           class="w-full mt-1 px-3 py-2 border border-sky-300 rounded-md shadow-sm focus:ring-sky-500 focus:border-sky-500">
                </div>

                <button type="submit"
                        class="w-full bg-sky-900 hover:bg-sky-800 text-white font-semibold py-2 px-4 rounded-md transition">
                    Login
                </button>
            </form>
        </div>
    </div>
@endsection

