<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subcription;

class SubcriptionController extends Controller
{
     public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'requirement' => 'nullable|string|max:1000',
        ]);

        Subcription::create($request->all());

        return back()->with('success', 'Subscribed successfully!');
    }
}
