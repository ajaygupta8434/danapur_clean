<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\welcomeEmail;
use Illuminate\Support\Facades\Mail;

class SignupController extends Controller
{
    // Show signup page
    public function signup()
    {
        return view('signup'); 
    }

    // Handle registration
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|digits:10|unique:users',
            'password' => 'required|confirmed|min:6',
            'image' => 'required|image|max:3000'
        ]);

        // Password hash
        $data['password'] = bcrypt($data['password']);

        // Image store
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads', 'public'); 
            $data['image'] = $path; 
        }

        // Create user
        $user = User::create($data);

        if ($user) {
            // Send welcome email
            Mail::to($user->email)->send(new welcomeEmail($user->username));

            return redirect()->back()
                ->with('showLogin', true) // triggers login modal
                ->with('success', 'Registration successful! Please login.');
        }

        return back()->with('error', 'Something went wrong.');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Important for session security
            return redirect()->route('home')->with('success', 'Login successful!');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ]);
    }

    // Logout user
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate session & regenerate CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('showLogin', true); // show login modal
    }
}
