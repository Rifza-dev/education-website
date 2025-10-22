@extends('app.layouts')

@section('title', 'Groups Management')

@section('content')

    <!-- Filters -->
    <div class="flex items-start px-6 w-full mb-2">
        <div class="flex flex-col gap-4 md:flex-row md:gap-10 w-full max-w-7xl items-center">
            <!-- Chapter -->
            <div class="flex flex-col md:flex-row items-start md:items-center gap-2 w-full md:w-auto">
                <label for="chapter" class="font-semibold text-sky-900">Chapter:</label>
                <select id="chapter" name="chapter"
                        class="text-sky-900 border border-sky-900 outline-none rounded-md shadow-sm px-3 py-2 w-full md:min-w-[200px]">
                    <option value="">Select Chapter</option>
                    @foreach($chapters as $chapter_name => $chapter_id)
                        <option value="{{ $chapter_id }}">{{ $chapter_name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Question Type -->
            <div class="flex flex-col md:flex-row items-start md:items-center gap-2 w-full md:w-auto">
                <label for="question_type" class="font-semibold text-sky-900">QuestionType:</label>
                <select id="question_type" name="question_type"
                        class="text-sky-900 border border-sky-900 outline-none rounded-md shadow-sm px-3 py-2 w-full md:min-w-[200px]">
                    <option value="">Select Type</option>
                    @foreach($questionTypes as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('test_name') }}">
        @csrf
        <input type="hidden" name="selected_question_ids" id="selected_question_ids">
        <input type="hidden" name="subject_id" id="subject_id" value="{{ $subject }}">
        <input type="hidden" name="class_id" id="subject_id" value="{{ $class }}">

        <div class="w-full px-4">
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow w-full">
            <div class="flex flex-col md:flex-row md:space-x-4 space-y-6 md:space-y-0">
                    <!-- Left Panel -->
                    <div class="w-full md:w-1/2 border rounded-lg bg-white">
                        <div class="px-4 py-2 border-b text-medium text-sky-900 bg-white rounded-t-lg">
                            Available Questions
                        </div>
                        <div id="question-list"
                             class="max-h-[580px] min-h-[300px] overflow-y-auto divide-y">
                            @foreach($questionsByChapter as $chapterName => $questions)
                                <div class="bg-sky-100 text-sky-900 px-2 py-2 font-bold">
                                    Chapter {{ $loop->iteration }}: {{ $chapterName }}
                                </div>

                                @foreach($questions as $question)
                                    <li class="flex flex-col question-item list-none px-4 py-4">
                                        <label class="flex items-center text-sm cursor-pointer">
                                            <input type="checkbox"
                                                   class="mr-2 accent-blue-900 question-checkbox"
                                                   data-id="{{ $question->id }}"
                                                   data-question="{{ $question->question }}"
                                                   data-type="{{ $question->question_type }}"
                                                   data-options='@json($question->options)'>

                                            <span class="text-sky-900 font-semibold text-[15px]">{{ $question->question }}</span>
                                        </label>

                                        @if($question->question_type === 'MCQ')
                                            <div class="ml-6 mt-2 flex flex-wrap gap-x-4 text-sm text-gray-700">
                                                @foreach($question->options as $index => $option)
                                                    @php $label = ['A', 'B', 'C', 'D'][$index]; @endphp
                                                    <span>({{ $label }}) {{ $option->option_text }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </li>

                                @endforeach
                            @endforeach
                        </div>
                    </div>

                    <!-- Right Panel -->
                    <div class="w-full md:w-1/2 border rounded-lg overflow-y-auto max-h-[650px] min-h-[300px] bg-white flex flex-col justify-between">
                        <div>
                            <div class="px-4 py-2 border-b text-medium text-sky-900 bg-white rounded-t-lg">Selected Questions</div>
                            <ul id="selected-questions" class="divide-y text-sm text-gray-700 px-4 py-2">
                                <li class="py-1 text-sky-900 italic" id="no-selection">No questions selected yet</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex flex-col sm:flex-row justify-between mt-6 px-2 gap-2 sm:gap-0">
                    <a href="{{ url()->previous() }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-md text-sm font-bold transition text-center">
                        Go Back
                    </a>
                    <button type="submit"
                            class="bg-pink-500 cursor-pointer hover:bg-pink-600 text-white px-6 py-2 rounded-md text-sm font-bold transition">
                        Create Test
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- JavaScript -->
    <script>
        const selectedIds = new Set();
        const hiddenInput = document.getElementById('selected_question_ids');
        const selectedContainer = document.getElementById('selected-questions');
        const questionList = document.getElementById('question-list');

        function bindCheckboxes() {
            document.querySelectorAll('.question-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', function () {
                    const id = this.dataset.id;
                    const type = this.dataset.type;
                    const question = this.dataset.question;
                    const options = JSON.parse(this.dataset.options);
                    const existing = document.getElementById('selected-' + id);

                    if (this.checked) {
                        selectedIds.add(id);
                        if (document.getElementById('no-selection')) document.getElementById('no-selection').remove();

                        const li = document.createElement('li');
                        li.id = 'selected-' + id;
                        li.className = 'py-2';

                        let html = `<div class="text-sky-900 font-semibold mb-1">${question}</div>`;
                        if (type === 'MCQ' && options.length) {
                            html += `<div class="flex flex-wrap gap-x-4 text-gray-700">`;
                            options.forEach((opt, index) => {
                                const label = String.fromCharCode(65 + index);
                                html += `<span>(${label}) ${opt.option_text}</span>`;
                            });
                            html += `</div>`;
                        }

                        li.innerHTML = html;
                        selectedContainer.appendChild(li);
                    } else {
                        selectedIds.delete(id);
                        if (existing) existing.remove();
                        if (selectedIds.size === 0) {
                            const placeholder = document.createElement('li');
                            placeholder.id = 'no-selection';
                            placeholder.className = 'text-sky-900 italic py-1';
                            placeholder.textContent = 'No questions selected yet';
                            selectedContainer.appendChild(placeholder);
                        }
                    }

                    hiddenInput.value = Array.from(selectedIds).join(',');
                });
            });
        }

        function loadQuestions() {
            const type = document.getElementById('question_type').value;
            const chapter = document.getElementById('chapter').value;
            const subjectId = document.getElementById('subject_id').value;

            fetch(`/questions/filter?question_type=${type}&chapter_id=${chapter}&subject_id=${subjectId}`)
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    let chapterIndex = 1;

                    for (const [chapterName, questions] of Object.entries(data)) {
                        html += `<div class="bg-sky-100 text-sky-900 px-4 py-2 font-bold">Chapter ${chapterIndex++}: ${chapterName}</div>`;
                        questions.forEach(question => {
                            html += `
                        <li class="flex flex-col question-item list-none px-4 py-4">
                            <div class="flex items-center text-sm">
                                <input type="checkbox"
                                    class="mr-2 cursor-pointer accent-blue-900 question-checkbox"
                                    data-id="${question.id}"
                                    data-question="${question.question}"
                                    data-type="${question.question_type}"
                                    data-options='${JSON.stringify(question.options)}'>
                                <span class="text-sky-900 font-semibold text-[15px]">
                                    ${question.question}
                                </span>
                            </div>`;

                            if (question.question_type === 'MCQ') {
                                html += `<div class="ml-6 mt-2 flex flex-wrap gap-x-4 text-sm text-gray-700">`;
                                question.options.forEach((opt, index) => {
                                    const label = String.fromCharCode(65 + index);
                                    html += `<span>(${label}) ${opt.option_text}</span>`;
                                });
                                html += `</div>`;
                            }

                            html += `</li>`;
                        });
                    }

                    questionList.innerHTML = html;
                    bindCheckboxes();
                });
        }

        document.getElementById('question_type').addEventListener('change', loadQuestions);
        document.getElementById('chapter').addEventListener('change', loadQuestions);
        bindCheckboxes();
    </script>
@endsection
