<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Book;
use Illuminate\Http\Request;

class SubjectController extends Controller
{

    public function index()
    {
        $subjects = Book::with('class')->get();
        return view('admin.allSubjects', compact('subjects'));
    }

    public function create()
    {
        return view('admin.subject.create');
    }

    public function store(Request $request)
    {
        $subjectName = $request->input('subject_name');
        $class = Batch::where('class_name', 'like', '%' . $request->input('class_name') . '%')->get();
        Book::create([
            'name' => $subjectName,
            'class_id' => $class[0]->id,
            'icon' => 'fa-solid fa-dna'
        ]);
        return redirect()->route('admin.subjects');
    }

    public function edit($id)
    {
        $subject = Book::find($id);
        return view('admin.subject.edit', compact('subject'));
    }

    public function update(Request $request, $id)
    {

        $subject = Book::findOrFail($id);
        $class = Batch::where('class_name', 'like', '%' . $request->input('class_name') . '%')->first();

        $subject->update([
            'class_name' => $request->get('name'),
            'class_id' => $class->id,
        ]);

        return redirect()->route('admin.subjects');
    }

    public function delete($id)
    {
        $subject = Book::find($id);
        $subject->delete();
        return redirect()->route('admin.subjects');
    }
}
