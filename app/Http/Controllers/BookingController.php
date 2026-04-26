<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        return response()->json(Booking::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'booking_date' => 'required|date',
            'service_type' => 'required',
        ]);

        $booking = Booking::create($validated);

        return response()->json([
            'message' => 'Booking berhasil',
            'data' => $booking
        ]);
    }

    public function show($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        return response()->json($booking);
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $booking->update($request->all());

        return response()->json([
            'message' => 'Updated',
            'data' => $booking
        ]);
    }

    public function destroy($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $booking->delete();

        return response()->json([
            'message' => 'Deleted'
        ]);
    }
}