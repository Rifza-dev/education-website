<!-- Scrollable Test List -->
<div id="test-container" class="flex-1 overflow-y-auto space-y-3 pr-1">
    @forelse($allTests as $test)
        <div class="flex flex-col sm:flex-row justify-between sm:items-center px-4 py-3 border border-sky-200 rounded-md hover:bg-sky-50 transition group">
            <div class="text-sky-900 font-semibold text-base sm:text-lg mb-2 sm:mb-0">
                {{ $test->name }}
            </div>

            <!-- Hover Icons -->
            <div class="flex justify-end sm:justify-start space-x-4 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition">
                <!-- View -->
                <a href="{{ route('tests.show', $test->id) }}" title="View">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-sky-500 hover:text-sky-700"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                    </svg>
                </a>

                <!-- PDF Download -->
                <a href="{{ route('tests.download', $test->id) }}" title="Download PDF">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-sky-500 hover:text-sky-700"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m0 0l-6-6m6 6l6-6"/>
                    </svg>
                </a>
                <form action="{{route('delete.test', $test->id)}}" method="POST"
                      class="inline-block"
                      onsubmit="return confirm('Are you sure you want to delete this test?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-red-600 hover:text-red-800 font-medium transition">
                        <i class="fa-solid fa-trash text-sky-500 hover:text-sky-700 cursor-pointer"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center text-sky-700 py-10 font-medium">
            No test Available.
        </div>
    @endforelse
</div>
