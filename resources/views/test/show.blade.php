@extends('app.layouts')

@section('title', 'Tests')
@section('content')
    @if ($allTests->isEmpty() && count($allTests) === 0)
        <div class="flex justify-center ">
            <a
                href="{{ route('teacher.dashboard') }}"
                class="relative flex items-center justify-center h-16 w-48 bg-gradient-to-r from-[#164273] to-[#1e4f8f] text-white font-semibold text-xl rounded-2xl shadow-lg hover:shadow-2xl hover:from-[#1e4f8f] hover:to-[#164273] transform hover:-translate-y-1 transition-all duration-300 ease-in-out"
            >
                <span class="tracking-wide">Create a Test</span>
                <span
                    class="absolute inset-0 rounded-2xl ring-1 ring-white/10 hover:ring-white/3 0 transition duration-300"
                ></span>
            </a>
        </div>


    @else
        <div class="bg-white rounded-md shadow px-4 py-6 h-[85vh] flex flex-col overflow-hidden">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-4 gap-3 flex-shrink-0">
                <div class="flex items-center space-x-2 text-sky-900 font-bold text-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    <span>All Created Tests</span>
                </div>
                    <div class="teacher-exam-search-bar bg-color_F0F9FF  rounded-lg shadow-sm">
                        @include('test.test-filters')
                    </div>

            </div>
            @include('test.tests-list')

            <div class="flex-shrink-0 bg-white mt-3 pt-1 border-sky-100">
                <a href="{{route('teacher.dashboard')}}"
                   class="flex items-center justify-center w-full px-4 py-2 border border-sky-200 rounded-md text-sky-600 text-sm font-medium hover:text-sky-800 hover:bg-sky-50 transition">
                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create A Test
                </a>
            </div>
        </div>
    @endif
@endsection
