@extends('admin.layout.app')

@section('title', 'School Management')

@section('content')
    <div class="min-h-[600px] sm:min-h-[830px] w-full mx-auto bg-gray-100 rounded-2xl p-4 sm:p-6 overflow-hidden"
         style="font-family: 'Outfit', sans-serif;">
        <div class="flex flex-col lg:flex-row gap-4 h-full">
            <!-- Teachers Section -->
            <div class="flex-1 bg-white rounded-lg shadow-md p-4 flex flex-col overflow-hidden">
                <!-- Header -->
                <div class="flex justify-between items-center mb-4 shrink-0">
                    <h2 class="text-xl sm:text-2xl font-semibold text-[#164273] flex items-center">
                        <i class="fa-solid fa-user-group mr-2"></i> Teachers
                    </h2>
                </div>

                <!-- Scrollable Teachers List -->
                <div class="flex-1 overflow-auto space-y-2">
                    @forelse($teachers as $teacher)
                        <div class="group group-card hover:bg-[#F0F9FF] border border-[#ABC4E5] rounded-lg p-3 transition">
                            <div class="flex justify-between items-center">
                                <div class="text-[#164273] text-base sm:text-[16px] font-semibold flex items-center">
                                    <i class="fa-solid fa-user mr-2"></i> {{ $teacher->name }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500">No teachers found.</div>
                    @endforelse
                </div>
            </div>

            <!-- Classes Section -->
            <div class="flex-1 bg-white rounded-lg shadow-md p-4 flex flex-col overflow-hidden">
                <!-- Header -->
                <div class="flex justify-between items-center mb-4 shrink-0">
                    <h2 class="text-xl sm:text-2xl font-semibold text-[#164273] flex items-center">
                        <i class="fa-solid fa-book mr-2"></i> Classes
                    </h2>
                </div>

                <!-- Scrollable Classes List -->
                <div class="flex-1 overflow-auto space-y-2">
                    @forelse($classes as $class)
                        <div class="group test-card hover:bg-[#F0F9FF] border border-[#ABC4E5] rounded-lg p-3 flex justify-between items-center transition">
                            <div class="flex items-center w-full">
                                <i class="opacity-0 group-hover:opacity-100 fa-solid fa-grip-dots-vertical text-[#ABC4E5] mr-3"></i>
                                <div class="text-[#164273] font-semibold text-base sm:text-[16px] flex-1">{{ $class->class_name }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500">No classes found.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
