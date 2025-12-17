<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{
    public function login()
    { 
        try {
            return view('backend.pages.login');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Unable to load the login page. Please try again later.');
        }
    }

    public function doLogin(Request $request)
    {
        try {
            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials)) {
                return redirect()->route('admin.dashboard')->with('success', 'Sign In Successful.');
            }

            return redirect()->back()->with('error', 'Invalid credentials. Please try again.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong during login. Please try again later.');
        }
    }

    public function logout()
    {
        try {
            Auth::logout();
            return redirect()->route('admin.login')->with('success', 'Sign out successful.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong during logout. Please try again.');
        }
    }
}
