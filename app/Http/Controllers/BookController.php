<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Test;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function getBooks($classId)
    {
        $books = Book::where('class_id', $classId)->get(['id', 'name']);
        return response()->json($books);
    }
    public function getTests(Request $request)
    {
        $query = Test::where('teacher_id', auth()->id());

        if ($request->class_id) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->book_id) {
            $query->where('book_id', $request->book_id);
        }

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $allTests = $query->get();

        return view('test.tests-list', compact('allTests'))->render();
    }


}
