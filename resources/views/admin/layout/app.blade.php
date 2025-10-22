<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800 flex min-h-screen">

<!-- Sidebar -->
<aside id="sidebar"
       class="fixed top-0 left-0 h-full w-64 bg-gradient-to-b from-[#1F244A] to-[#0A0F2E] text-white shadow-xl transition-transform duration-300 transform -translate-x-full md:translate-x-0 z-50">
    <div class="p-5 border-b border-gray-700 flex items-center justify-between">
        <a href="{{ route('homepage.index') }}" class="text-2xl font-bold tracking-wide hover:text-sky-400 transition">
            QUIZARE
        </a>
        <button id="closeSidebar" class="md:hidden text-gray-300 hover:text-white">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
    </div>

    <nav class="mt-8">
        <ul class="space-y-1">
            <li><a href="{{ route('admin.users') }}" class="flex items-center px-5 py-3 hover:bg-sky-600 rounded-lg transition"><i class="fa-solid fa-user-group mr-3 text-sky-300"></i> <span>Users</span></a></li>
            <li><a href="{{ route('admin.allTests') }}" class="flex items-center px-5 py-3 hover:bg-sky-600 rounded-lg transition"><i class="fa-solid fa-clipboard-check mr-3 text-sky-300"></i> <span>Tests</span></a></li>
            <li><a href="{{ route('admin.classes') }}" class="flex items-center px-5 py-3 hover:bg-sky-600 rounded-lg transition"><i class="fa-solid fa-school mr-3 text-sky-300"></i> <span>Classes</span></a></li>
            <li><a href="{{ route('admin.subjects') }}" class="flex items-center px-5 py-3 hover:bg-sky-600 rounded-lg transition"><i class="fa-solid fa-book-open mr-3 text-sky-300"></i> <span>Subjects</span></a></li>
            <li><a href="{{ route('admin.allSchools') }}" class="flex items-center px-5 py-3 hover:bg-sky-600 rounded-lg transition"><i class="fa-solid fa-building mr-3 text-sky-300"></i> <span>Schools</span></a></li>
        </ul>
    </nav>

    <div class="absolute bottom-0 w-full p-5 border-t border-gray-700 text-sm text-gray-300">
        <p class="text-center">&copy; {{ date('Y') }} QUIZARE</p>
    </div>
</aside>

<!-- Top Navbar -->
<header class="fixed top-0 left-0 md:left-64 right-0 h-14 bg-white shadow flex items-center justify-between px-6 z-40 border-b border-gray-200">
    <div class="flex items-center gap-4">
        <button id="openSidebar" class="md:hidden text-gray-700 hover:text-sky-700">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
        <h1 class="text-sky-900 font-semibold text-lg">Admin Dashboard</h1>
    </div>
    <div class="flex items-center space-x-6">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center text-gray-700 hover:text-sky-700 transition">
            <i class="fas fa-lock mr-2"></i> Dashboard
        </a>
        <a href="{{ route('admin.logout') }}" class="flex items-center text-red-600 hover:text-red-700 transition">
            <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
        </a>
    </div>
</header>

<!-- Main Content -->
<main class="flex-1 md:ml-64 mt-14 p-4 sm:p-8 bg-gradient-to-br from-white via-sky-50 to-sky-100 min-h-[calc(100vh-56px)]">
    @yield('content')
</main>

<script>
    const sidebar = document.getElementById('sidebar');
    const openSidebar = document.getElementById('openSidebar');
    const closeSidebar = document.getElementById('closeSidebar');

    openSidebar?.addEventListener('click', () => sidebar.classList.remove('-translate-x-full'));
    closeSidebar?.addEventListener('click', () => sidebar.classList.add('-translate-x-full'));
</script>

</body>
</html>
