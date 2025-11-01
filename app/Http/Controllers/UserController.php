<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function addUser(Request $request)
    {
        // 🔹 Validation (safe data ke liye)
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'phone'     => 'required|unique:users,phone',
            'village'   => 'nullable|string|max:255',
            'district'  => 'nullable|string|max:255',
            'state'     => 'nullable|string|max:255',
            'pin_code'  => 'nullable|string|max:10',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // 🔹 New user object
        $user = new User();
        $user->name       = $request->name;
        $user->email      = $request->email;
        $user->phone      = $request->phone;
        $user->village    = $request->village;
        $user->district   = $request->district;
        $user->state      = $request->state;
        $user->pin_code   = $request->pin_code;

        // 🔹 Photo upload
        if ($request->hasFile('photo')) {
            $imageName = time().'.'.$request->photo->extension();  
            $request->photo->move(public_path('uploads'), $imageName);
            $user->photo = 'uploads/' . $imageName; // path save karo
        }

        // 🔹 Save in DB
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'User saved successfully!',
            'data' => $user
        ]);
    }
}
