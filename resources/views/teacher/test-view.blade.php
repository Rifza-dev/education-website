@extends('app.layouts')

@section('title', 'Groups Management')

@section('content')
    <div class="w-full max-w-4xl mx-auto border rounded-xl bg-white overflow-hidden shadow-sm print:w-full print:border-none print:rounded-none print:shadow-none print:mx-0">

        <!-- Questions Section -->
        <div class="max-h-[580px] overflow-y-auto px-4 py-6 print:max-h-none print:overflow-visible sm:px-6 md:px-8">

            @foreach($test->questions as $index => $question)
                <li class="break-inside-avoid mb-6 flex flex-col question-item list-none">

                    <!-- Question Text -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 text-sm">
                    <span class="text-sky-900 font-semibold text-[16px] sm:text-[18px] leading-snug">
                        {{ $index + 1 }}. {{ $question->question }}
                    </span>
                    </div>

                    <!-- Short Question Answer Space -->
                    @if($question->question_type === 'Short')
                        <span class="block border border-[#ABC4E5] rounded-md w-full mt-4 h-[150px] sm:h-[200px]"></span>
                    @endif

                    <!-- MCQs -->
                    @if($question->question_type === 'MCQ')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2 mt-4 ml-[10px] text-gray-700 text-[16px] sm:text-[17px]">
                            @foreach($question->options as $i => $option)
                                @php $label = ['A', 'B', 'C', 'D'][$i]; @endphp
                                <span>({{ $label }}) {{ $option->option_text }}</span>
                            @endforeach
                        </div>
                    @endif
                </li>
            @endforeach
        </div>

        <!-- Print Button -->
        <div class="flex justify-center sm:justify-end px-4 py-3 border-t bg-white print:hidden">
            <button
                onclick="window.print()"
                class="flex items-center justify-center space-x-2 text-white bg-sky-900 hover:bg-sky-800 transition-colors duration-200 px-4 py-2 rounded-lg shadow-md text-[15px] sm:text-[16px]"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-6 0v4m0 0h6m-6 0H6"/>
                </svg>
                <span>Print</span>
            </button>
        </div>

    </div>
@endsection
