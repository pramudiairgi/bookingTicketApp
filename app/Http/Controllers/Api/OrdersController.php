<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Orders;
use App\Models\Trips;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'qty' => 'required|integer|min:1',
        ]);

        $trip = Trips::find($request->trip_id);

        if ($trip->available_seats < $request->qty) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, kursi tidak mencukupi, Sisa kursi: ' . $trip->available_seats
            ], 400);
        }

        $totalPrice = $trip->price * $request->qty;

        $order = Orders::create([
            'user_id' => $request->user()->id,
            'trip_id' => $request->trip_id,
            'qty' => $request->qty,
            'total_price' => $totalPrice,
            'status' => 'success'
        ]);

        $trip->available_seats -= $request->qty;
        $trip->save();

        return response()->json([
            'success' => true,
            'message' => 'Pemesanan tiket berhasil!',
            'data' => $order,
        ], 201);
    }

    public function index(Request $request)
    {
        $history = Orders::where('user_id', $request->user()->id)
            ->with([
                'trip.origin',
                'trip.destination',
            ])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar tiket!',
            'data' => $history,
        ], 200);
    }
}
