<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = Batch::all();
        return view('admin.classes.index', compact('classes'));
    }


    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $batchName = $request->get('name');
        Batch::create([
            'class_name' => $batchName
        ]);
        return redirect()->route('admin.classes');
    }
    public function edit($batchId)
    {
        $batch = Batch::find($batchId);
        return view('admin.classes.edit', compact('batch'));
    }
    public function update($classId, Request $request)
    {
        $batch = Batch::findOrFail($classId);

        $batch->update([
            'class_name' => $request->get('name')
        ]);

        return redirect()->route('admin.classes');
    }

    public function delete($id)
    {
        $batch = Batch::find($id);
        $batch->delete();
        return redirect()->route('admin.classes');
    }
}
