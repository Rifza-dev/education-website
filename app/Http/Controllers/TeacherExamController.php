<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Book;
use App\Models\Chapter;
use App\Models\Option;
use App\Models\Question;
use App\Models\Test;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use function PHPUnit\Framework\matches;

class TeacherExamController extends Controller
{
    public function index()
    {
        $view = view('teacher.index');
        $view->classes = Batch::all();
        return $view;
    }

    public function filter($subject) {
        $view = view('teacher.filters');
        $view->chapters = chapter::where('book_id', $subject)->get();
        $view->questionTypes = ['Short', 'MCQ'];
        return $view;
    }
   public function studentClass($batch)
    {
        $view = view('teacher.subjects');
        $view->class = $batch;
        $view->subjects = Book::where('class_id', $batch)->get();
        return $view;
    }
    public function create(Book $subject)
    {
        $chapters = Chapter::where('book_id', $subject->id)->pluck('id', 'chapter_name');
        $questionTypes = ['MCQ', 'Short', 'Long']; // or however you're defining them
        $class = $subject->class->id;

        $questionsByChapter = Question::with(['chapter', 'options'])
            ->where('book_id', $subject->id)
            ->get()
            ->groupBy(function ($q) {
                return optional($q->chapter)->chapter_name ?? 'Uncategorized';
            });
        $subject = $subject->id;

        return view('teacher.create', compact('chapters', 'questionTypes', 'questionsByChapter', 'subject', 'class'));
    }

    public function testName(Request $request)
    {
        $questionIdsString = $request->input('selected_question_ids');
        $subjectId = $request->get('subject_id');
        $classId = $request->get('class_id');

        $questionIds = array_map('intval', explode(',', $questionIdsString));

        return view('test.name')
            ->with('questionIds', $questionIds)
            ->with('subjectId', $subjectId)
            ->with('classId', $classId);

    }

    public function store(Request $request) {
        $test = Test::create([
            'name' => $request->input('test_name'),
            'teacher_id' => auth()->id(),
            'book_id' => $request->input('subject_id'),
            'class_id' => $request->input('class_id'),
        ]);
        $questionIds = explode(',', $request->input('question_ids'));
        $test->questions()->attach($questionIds);
        return redirect()->route('all_tests_show');
    }

    public function allTestShow()
    {
        $view = view('test.show');
        $view->allTests = Test::where('teacher_id', auth()->id())->get();

        $view->Classes = Batch::all();
        $view->Books = Book::all();
        return $view;
    }

    // Show detailed test
    public function view($id)
    {
        $test = Test::with('questions.options')->findOrFail($id);
        $test->questions = $test->questions->sortBy(function ($q) {
            return match ($q->question_type) {
                'MCQ' => 0,
                'Short' => 1,
                default => 1,
            };
        })->values();
        return view('teacher.test-view', compact('test'));
    }

    public function print($id)
    {
        $test = Test::with('questions.options')->findOrFail($id);
        return view('teacher.test-print', compact('test'));
    }

    public function filterQuestions(Request $request)
    {
        $subjectId = $request->input('subject_id');
        $chapterId = $request->input('chapter_id');
        $questionType = $request->input('question_type');

        $query = Question::with('chapter')
            ->whereHas('chapter', function ($q) use ($subjectId) {
                $q->where('book_id', $subjectId);
            });

        if ($chapterId) {
            $query->where('chapter_id', $chapterId);
        }

        if ($questionType) {
            $query->where('question_type', $questionType);
        }

        $questions = $query->get()->groupBy(fn ($q) => $q->chapter->chapter_name);

        $formatted = [];

        foreach ($questions as $chapterName => $chapterQuestions) {
            $formatted[$chapterName] = $chapterQuestions->map(function ($q) {
                return [
                    'id' => $q->id,
                    'question' => $q->question,
                    'question_type' => $q->question_type,
                    'options' => $q->options, // Assuming $q->options is already an array or casted
                ];
            });
        }

        return response()->json($formatted);
    }

    public function downloadPdf($id)
    {
        $test = Test::with('questions.options')->findOrFail($id);
        $test->questions = $test->questions->sortBy(function ($q) {
            return match ($q->question_type) {
                'MCQ' => 0,
                'Short' => 1,
                default => 2,
            };
        })->values();
        $pdf = Pdf::loadView('test.pdf', compact('test'));
        return $pdf->download( $test->name . '.pdf');
    }
    public function deleteTest($id)
    {
        $test = Test::find($id);
        $test->delete();
        return redirect()->route('all_tests_show');
    }

}
