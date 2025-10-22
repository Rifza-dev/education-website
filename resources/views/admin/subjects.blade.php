@extends('admin.layout.app')

@section('title', 'Subjects')

@section('content')
    <div class="px-12 py-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-6">
            @foreach ($subjects as $subject)
                <a href="{{ route('admin.test.create', $subject->id) }}">
                    <div class="w-full">
                        <div class="subject-container cursor-pointer border border-sky-100 shadow-sm hover:shadow-md transition-all duration-300 flex items-center rounded-xl overflow-hidden bg-white h-[170px]">


                            <div class="flex justify-between items-center w-full p-6">
                                <div class="flex items-center gap-4">
                                    <div class="subject_icon bg-sky-100 text-sky-700 p-3 rounded-full text-xl">
                                        <i class="fa-solid {{$subject->icon}}"></i>
                                    </div>

                                    <div>
                                        <p class="text-sky-900 font-semibold text-lg">
                                            {{ $subject->name}}
                                            <span class="right_arrow hidden ml-2 text-medium text-sky-700">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <script>
        $(document).on('mouseenter mouseleave', '.subject-container', function (e) {
            const isEnter = e.type === 'mouseenter';
            $(this).toggleClass('bg-white', !isEnter);
            $(this).toggleClass('bg-sky-50', isEnter);
            $(this).find('.right_arrow').toggleClass('hidden', !isEnter);
            $(this).find('.subject_icon').toggleClass('bg-white', isEnter);
        });
    </script>

@endsection
