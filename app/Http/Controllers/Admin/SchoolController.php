<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = User::where('id','!=', auth()->id())->where('role_id',2)->get();
        $classes = Batch::all();
        return view('admin.schools.index', compact('teachers', 'classes'));
    }

    public function create()
    {
        return view('admin.schools.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:schools',
        ]);

        School::create($request->only('name', 'email'));
        return redirect()->route('schools.index')->with('success', 'School added.');
    }

    public function edit(School $school)
    {
        return view('admin.schools.edit', compact('school'));
    }

    public function update(Request $request, School $school)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:schools,email,' . $school->id,
        ]);

        $school->update($request->only('name', 'email'));
        return redirect()->route('admin.schools.index')->with('success', 'School updated.');
    }

    public function destroy(School $school)
    {
        $school->delete();
        return redirect()->route('admin.schools.index')->with('success', 'School deleted.');
    }

}
