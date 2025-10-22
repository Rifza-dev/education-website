<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\SignupConfirmation;
use Illuminate\Http\Request;
use App\Models\School;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SchoolAuthController extends Controller
{
    public function teacherLogin()
    {
        $authUser = true;
        return view('auth.school.login', compact('authUser'));
    }
    public function showLoginForm()
    {
        $authUser = request()->hasCookie('authUser');
        return view('auth.school.login', compact('authUser'));
    }

    public function login(Request $request, School $school)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();
            return redirect()->route('homepage.index');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    // Register POST
    public function register(Request $request)
    {
        $school = School::create([
           'name' =>  $request->name,
            'status' => 1
        ]);
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'role_id'   => 1,
                'school_id' => $school->id,
                'password'  => Hash::make($request->password),
        ]);
            cookie()->queue(cookie()->forever('authUser', 1));
            $user->notify(new SignupConfirmation($user));
            return view('welcome');
    }
    function loginOut()
    {
        Auth::logout();
        return view('quizair.logout-info');
    }
}
