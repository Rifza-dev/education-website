<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Book;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\School;
use App\Models\Test;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {

        if ($user = auth()->user()) {
            if ($user->role_id === 2) {
                return redirect()->route('all_tests_show');
            }

            if ($user->role_id === 1 || $user->role_id === 4) {
                return redirect()->route('admin.homepage');
            }

            if ($user->role_id === 3) {
                return redirect()->route('student-subjects');
            }

        }else {
            return redirect()->route('school.login');
        }

    }

    public function login()
    {
        return view('admin.loginform');
    }

    public function AdminLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('web')->attempt($credentials)) {
            // Check if user is admin
            if (Auth::user()->role_id === 1) {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('home');
            }
        }else{
            return redirect()->route('admin-login')->with('error', 'Invalid Credentials');
        }

    }

    public function getStarted()
    {
        return view('admin.dashboard');
    }
    public function adminDashboard()
    {
        $teachers = User::where('id','!=', auth()->id())->where('role_id',2)->get();
        $classes = Batch::all();
        return view('admin.schools.index', compact('teachers', 'classes'));
    }

    public function users()
    {
        $authUser = auth()->user();
        if ($authUser->role_id === 1) {
            $users = User::where('school_id', $authUser->school_id)->get();
        }else {
            $users = User::all();
        }
        return view('admin.users.index', compact('users'));
    }
    public function schools()
    {
        $schools = School::all();
        return view('admin.schools.all_schools', compact('schools'));
    }
    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $school_id = auth()->user()->school_id;
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);
        // Map roles to role_ids
        $roles = [
            'admin' => 1,
            'teacher' => 2,
            'student' => 3,
        ];

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $roles[$request->role], // safely mapped role
            'school_id' => $school_id,
            'admin_created' => true,
        ]);

        return redirect()->route('admin.users');
    }
    public function deleteUser($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->route('admin.users');
    }

}
