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
            'customer_id' => 'required|integer',
            'vehicle_id' => 'required|integer',
            'booking_date' => 'required|date',
            'type' => 'required|string',
        ]);

        $booking = Booking::create([
            'customer_id' => $validated['customer_id'],
            'vehicle_id' => $validated['vehicle_id'],
            'booking_date' => $validated['booking_date'],
            'type' => $validated['type'],
            'status' => 'pending_payment',
        ]);

        return response()->json([
            'message' => 'Booking berhasil dibuat',
            'data' => $booking
        ], 201);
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