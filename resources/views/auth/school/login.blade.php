<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{$authUser ? 'Login' : 'Registration'}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    @vite('resources/css/app.css') <!-- or your preferred asset method -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

<header class="bg-white shadow ">
    <div class="max-w-screen-xl  px-4 py-3 flex items-center justify-between">

        <!-- Logo -->
        <a href="{{route('homepage.index')}}" class="text-3xl font-bold">
            <span class="text-pink-600 font-bold ">Q</span><span class="text-pink-600">uiz</span><span class="text-sky-900">are</span>
        </a>
    </div>
</header>
<main class="min-h-screen py-6 px-4">
    @if($authUser)
        @if($errors->any())
            <div class="mb-4 text-center text-red-600 bg-red-100 border border-red-300 p-3 rounded">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <div class="flex justify-center items-center">
            <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-sky-900">Login Through School</h2>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sky-900 font-semibold mb-1">Email</label>
                        <input type="email" name="email" autocomplete="off"  class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sky-900 font-semibold mb-1">Password</label>
                        <input type="password" name="password" autocomplete="new-password"  class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required>
                    </div>

                    <button type="submit" class="w-full bg-sky-900 text-white py-2 rounded hover:bg-sky-800">
                        Login
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="flex justify-center items-center">
            <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-sky-900">Register Through School</h2>

                </div>

                <form method="POST" action="{{ route('register')}}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sky-900 font-semibold mb-1">Name</label>
                        <input type="text" name="name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sky-900 font-semibold mb-1">Email</label>
                        <input type="email" name="email" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sky-900 font-semibold mb-1">Password</label>
                        <input type="password" name="password" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required>
                    </div>

                    <button type="submit" class="w-full bg-sky-900 text-white py-2 rounded hover:bg-sky-800">
                        Register
                    </button>
                </form>
            </div>
        </div>
    @endif
</main>
</body>
</html>
