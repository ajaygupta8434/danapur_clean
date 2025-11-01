<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class addserviceController extends Controller
{
    public function addService(){
        return view('admin.addservice');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'hero_banner' => 'required|image|mimes:jpg,jpeg,png|max:4096',
            'point1' => 'required|string|max:255',
            'point2' => 'required|string|max:255',
            'point3' => 'required|string|max:255',
            'point4' => 'required|string|max:255',
        ]);
$imagePath = $request->file('image')->store('services', 'public');
        $bannerPath = $request->file('hero_banner')->store('services', 'public');

        Service::create([
            'admin_id' => Auth::guard('admin')->id(),
            'title' => $validated['title'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'hero_banner' => $bannerPath,
            'point1' => $validated['point1'],
            'point2' => $validated['point2'],
            'point3' => $validated['point3'],
            'point4' => $validated['point4'],
        ]);

        return redirect()->route('dashboard');
    }
        

 public function dashboard()
{
    $services = Service::all(); // sab services
    $users = User::all();       // sab users
   return view('admin.dashboard', compact('services', 'users'));
}


    }

