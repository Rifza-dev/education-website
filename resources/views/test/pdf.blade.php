<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $test->name }} - PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            margin: 40px;
            color: #1e293b; /* text-slate-800 */
        }
        h1 {
            margin-top: 0px;
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
            color: #0c4a6e; /* text-sky-900 */
        }
        .question {
            margin-bottom: 30px;
        }
        .question-number {
            font-weight: 600;
            color: #0c4a6e; /* text-sky-900 */
            margin-bottom: 6px;
        }
        .options {
            margin-left: 24px;
            color: #334155; /* text-slate-700 */
        }
        .options span {
            display: block;
            margin-bottom: 2px;
        }

        .short-answer {
            border-bottom: 1px solid #ccc;
            margin: 10px 0;
            height: 30px;
        }

        .short-answer-block {
            border: 1px solid #ccc;
            height: 100px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<h1>{{ $test->name }}</h1>

@foreach($test->questions as $index => $question)
    <div class="question">
        <div class="question-number">
            {{ $index + 1 }}. {{ $question->question }}
        </div>

        @if($question->question_type === 'MCQ')
            <div class="options">
                @foreach($question->options as $i => $option)
                    @php $label = ['A', 'B', 'C', 'D'][$i] ?? chr(65 + $i); @endphp
                    <span>({{ $label }}) {{ $option->option_text }}</span>
                @endforeach
            </div>
        @elseif($question->question_type === 'Short')
            <div class="short-answer-block"></div>
        @endif
    </div>
@endforeach

</body>
</html>
