<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function autoLogin(User $user)
    {
        Auth::login($user);
        return redirect('/')->with('success', 'Welcome, You are now logged in');
    }
}
