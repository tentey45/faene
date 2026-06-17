<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // List authenticated user's bookings
    public function index()
    {
        $bookings = Auth::user()->bookings()->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    // Handle user requesting a booking
    public function store(Request $request)
    {
        $request->validate([
            'booking_date'     => 'required|date|after_or_equal:today',
            'booking_time'     => 'required',
            'number_of_people' => 'required|integer|min:1|max:20',
            'special_request'  => 'nullable|string|max:500',
        ]);

        Booking::create([
            'user_id'          => Auth::id(),
            'booking_date'     => $request->booking_date,
            'booking_time'     => $request->booking_time,
            'number_of_people' => $request->number_of_people,
            'special_request'  => $request->special_request,
            'status'           => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Table booking requested successfully! We will review it shortly.');
    }

    // Show edit form for a user's own pending booking
    public function edit(Booking $booking)
    {
        // Only owner can edit, and only when pending
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        if ($booking->status !== 'pending') {
            return redirect()->route('bookings.index')->with('error', 'You can only edit bookings that are still pending.');
        }
        return view('bookings.edit', compact('booking'));
    }

    // Update a user's own pending booking
    public function update(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        if ($booking->status !== 'pending') {
            return redirect()->route('bookings.index')->with('error', 'You can only edit bookings that are still pending.');
        }

        $request->validate([
            'booking_date'     => 'required|date|after_or_equal:today',
            'booking_time'     => 'required',
            'number_of_people' => 'required|integer|min:1|max:20',
            'special_request'  => 'nullable|string|max:500',
        ]);

        $booking->update([
            'booking_date'     => $request->booking_date,
            'booking_time'     => $request->booking_time,
            'number_of_people' => $request->number_of_people,
            'special_request'  => $request->special_request,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully!');
    }

    // Delete a user's own pending booking
    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        if ($booking->status !== 'pending') {
            return redirect()->route('bookings.index')->with('error', 'You can only delete bookings that are still pending.');
        }

        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking cancelled and deleted successfully.');
    }

    // Admin view all bookings
    public function adminIndex()
    {
        $bookings = Booking::with('user')->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    // Admin approve booking
    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'approved']);
        return back()->with('success', 'Booking approved successfully!');
    }

    // Admin reject booking
    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);
        return back()->with('success', 'Booking rejected.');
    }
}
