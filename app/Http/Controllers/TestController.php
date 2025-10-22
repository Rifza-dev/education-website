<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Book;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\Test;
use App\Models\User;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        $authUser = auth()->user();
        if ($authUser->role_id === 1) {
            $userIds = User::where('school_id', $authUser->school_id)->pluck('id');
            $tests = Test::whereIn('teacher_id', $userIds)->get();
        }else {
            $tests = Test::all();
        }
        return view('admin.tests.index', compact('tests'));
    }

    public function create()
    {
        $view = view('admin.classes.create_test');
        $view->classes = Batch::all();
        return $view;

    }
    public function subjectCreate($subject)
    {
        $chapters = Chapter::where('book_id', $subject)->pluck('id', 'chapter_name');
        $questionTypes = ['MCQ', 'Short', 'Long'];

        $questionsByChapter = Question::with(['chapter', 'options'])
            ->where('book_id', $subject)
            ->get()
            ->groupBy(function ($q) {
                return optional($q->chapter)->chapter_name ?? 'Uncategorized';
            });

        return view('admin.tests.create', compact('chapters', 'questionTypes', 'questionsByChapter', 'subject'));
    }
    public function testName(Request $request)
    {
        $questionIdsString = $request->input('selected_question_ids');
        $subjectId = $request->get('subject_id');

        $questionIds = array_map('intval', explode(',', $questionIdsString));

        return view('admin.tests.name')
            ->with('questionIds', $questionIds)
            ->with('subjectId', $subjectId);


    }
    public function store(Request $request)
    {
        $test = Test::create([
            'name' => $request->input('test_name'),
            'book_id' => $request->input('subject_id'),
            'teacher_id' => 1,
        ]);
        $questionIds = explode(',', $request->input('question_ids'));
        $test->questions()->attach($questionIds);
        return redirect()->route('admin.allTests');
    }
    public function AdminStudentClass($batch)
    {
        $view = view('admin.subjects');
        $view->subjects = Book::where('class_id', $batch)->get();
        return $view;
    }
    public function delete($id)
    {
        Test::find($id)->delete();
        return redirect()->route('admin.allTests');
    }
}
