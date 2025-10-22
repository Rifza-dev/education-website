<header class="bg-white shadow">
    <div class="w-full px-4 py-3 flex items-center justify-between">
        <!-- Logo (left aligned) -->
        <a href="{{route('all_tests_show')}}"
           class="text-3xl font-bold"> <span class="text-pink-600 font-bold ">Q</span><span class="text-pink-600">uiz</span><span class="text-sky-900">are</span> </a>

        <!-- Center Navigation (always visible, flex container) -->
        <div class="flex items-center justify-center gap-10 mx-auto mt-4">
            <a href="{{ route('teacher.dashboard') }}" class="relative text-[18px] font-semibold text-sky-900 transition-all duration-300 hover:text-pink-600 group">
                Classes
                <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-pink-600 transition-all duration-300 group-hover:w-full"></span></a>
            <a href="{{ route('all_tests_show') }}" class="relative text-[18px] font-semibold text-pink-600 group">
                Tests
                <span class="absolute left-0 -bottom-1 w-full h-[2px] bg-pink-600 transition-all duration-300"></span>
            </a>
        </div>


        <!-- Logout button (right aligned) -->
        <div class="flex justify-center items-center bg-pink-600 rounded-xl px-4 py-2">
            <a href="{{ route('admin.logout') }}">
                <span class="text-white">LOGOUT</span>
            </a>
        </div>
    </div>
</header>
