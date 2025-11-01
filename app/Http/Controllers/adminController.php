<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
public function dashboard()
{
    // Only admin access
    if (!Auth::guard('admin')->check()) {
        return redirect()->route('adminlogIn');
    }

    // Fetch all data
    $bookings = Booking::with('service')->get(); // Orders table
    $services = Service::all();                  // Services section
    $users    = User::all();                     // Customers section

    // Count data for dashboard cards
    $totalBookings = Booking::count();
    $completedJobs = Booking::where('status', 'completed')->count();
    $pendingJobs   = Booking::where('status', 'pending')->count();

    // Pass all variables to view
    return view('admin.dashboard', compact(
        'bookings',
        'services',
        'users',
        'totalBookings',
        'completedJobs',
        'pendingJobs'
    ));
}




    public function adminlogIn()
    {
        return view('admin.logIn');
    }

    public function adminsignUp()
    {
        return view('admin.signUp');
    }

    public function signup(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'phone' => 'nullable|string|max:15',
            'role' => 'required|in:admin,super_admin,manager',
            'password' => 'required|confirmed|min:5',
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'status' => 1,
        ]);

        if ($admin) {
            return redirect()->route('adminlogIn');
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Log In successful!');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('adminlogIn');
    }
}
