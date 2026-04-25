<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trips;
use Illuminate\Http\Request;

class TripsController extends Controller
{
    public function index(Request $request)
    {
        $query = Trips::with(['origin', 'destination']);

        if ($request->has('origin_id') && $request->origin_id != '') {
            $query->where('origin_id', $request->origin_id);
        }

        if ($request->has('destination_id') && $request->destination_id != '') {
            $query->where('destination_id', $request->destination_id);
        }

        $trips = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Hasil pencarian daftar bus',
            'data' => $trips
        ], 200);
    }
}
