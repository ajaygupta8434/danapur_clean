<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class serviceController extends Controller
{
    public function servicelist()
    {
        $services = Service::all();
        return view('service', compact('services'));
    }

    // Service details with ratings
    public function show($id)
    {
        // service ke sath ratings + user load karo
        $service = Service::with('ratings.user')->findOrFail($id);

        // average rating aur total reviews nikalo
        $averageRating = $service->ratings()->avg('rating') ?? 0;
        $totalReviews  = $service->ratings()->count();

        return view('service_detail', compact('service', 'averageRating', 'totalReviews'));
    }

    // Store rating
    public function storeRating(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment'=> 'nullable|string',
        ]);

        $service = Service::findOrFail($id);

        $service->ratings()->create([
            'user_id' => auth()->id(), // agar users login hote hain
            'name'    => $request->name, // agar guest allowed hain
            'rating'  => $request->rating,
            'review'  => $request->comment,
        ]);

        return redirect()->back()->with('rating_success', 'Thank you for your rating!');
    }
}
