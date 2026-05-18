<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Booking;
use App\Models\Testimonial;
use Carbon\Carbon;

class TravelController extends Controller
{
    public function index()
    {
        $destinations = Destination::orderBy('is_popular', 'desc')
            ->orderBy('price', 'asc')
            ->get();
        
        $popularDestinations = Destination::where('is_popular', true)
            ->limit(4)
            ->get();
        
        $testimonials = Testimonial::where('is_approved', true)
            ->latest()
            ->limit(6)
            ->get();
        
        return view('travel.index', compact('destinations', 'popularDestinations', 'testimonials'));
    }

    public function bookNow(Request $request)
    {
        $request->validate([
            'destination_id' => 'nullable|exists:destinations,id',
            'package_name' => 'nullable|string|max:255',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'total_people' => 'required|integer|min:1|max:20',
            'travel_date' => 'required|date|after:today',
        ]);

        $totalPrice = 0;
        $destinationName = null;

        if ($request->destination_id) {
            $destination = Destination::findOrFail($request->destination_id);
            $totalPrice = $destination->price * $request->total_people;
            $destinationName = $destination->name;
        } elseif ($request->package_name) {
            // For special packages
            $basePrice = 2000000; // Base price for package
            $totalPrice = $basePrice * $request->total_people;
            $destinationName = $request->package_name;
        }

        $booking = Booking::create([
            'booking_code' => Booking::generateBookingCode(),
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'destination_id' => $request->destination_id,
            'package_name' => $request->package_name,
            'total_people' => $request->total_people,
            'travel_date' => $request->travel_date,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        return redirect()->route('booking.confirmation', $booking->booking_code)
            ->with('success', 'Booking created successfully! Please complete your payment.');
    }

    public function bookingConfirmation($bookingCode)
    {
        $booking = Booking::with('destination')
            ->where('booking_code', $bookingCode)
            ->firstOrFail();
        
        return view('travel.confirmation', compact('booking'));
    }

    public function searchDestinations(Request $request)
    {
        $query = Destination::query();
        
        if ($request->has('q') && $request->q) {
            $query->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('city', 'like', '%' . $request->q . '%')
                  ->orWhere('country', 'like', '%' . $request->q . '%');
        }
        
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        $destinations = $query->orderBy('price', 'asc')->get();
        
        if ($request->ajax()) {
            return response()->json($destinations);
        }
        
        return redirect()->route('home')->with('destinations', $destinations);
    }

    public function getDestinationDetail($id)
    {
        $destination = Destination::findOrFail($id);
        return response()->json($destination);
    }

    public function myBookings(Request $request)
    {
        $email = $request->get('email');
        $bookings = Booking::with('destination')
            ->where('customer_email', $email)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('travel.my-bookings', compact('bookings'));
    }
}