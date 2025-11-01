<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Show booking form with service + related services
   public function booking($slug, $id)
{
    // service ke sath ratings + user load karna jaruri hai
    $service = Service::with('ratings.user')->findOrFail($id);

    // Related services (same jaise pehle)
    $relatedServices = Service::where('id', '!=', $id)
                              ->latest()
                              ->take(4)
                              ->get();

    // Ratings calculation
    $averageRating = $service->ratings()->avg('rating') ?? 0;
    $totalReviews  = $service->ratings()->count();

    // View me sab pass karo
    return view('booking', compact(
        'service',
        'relatedServices',
        'averageRating',
        'totalReviews'
    ));
}


    // Store booking
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
            'date' => 'required|date',
        ]);

        Booking::create([
            'service_id' => $request->service_id,
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'date'       => $request->date,
            'status'     => 'pending',
        ]);

        return redirect('/')->with('success', '🎉 Booking Successful! We will contact you soon.');

    }
   
}
