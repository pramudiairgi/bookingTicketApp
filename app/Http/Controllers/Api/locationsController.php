<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Locations;
use Illuminate\Http\Request;

class locationsController extends Controller
{
    public function index()
    {
        $locations = Locations::all();

        return response()->json([
            'success' => true,
            'message' => 'Daftar semua kota berhasil diambil',
            'data' => $locations
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'city_name' => 'required|string|unique:locations,city_name|max:255',
        ]);

        $locations = Locations::create([
            'city_name' => $request->city_name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kota baru berhasil ditambahkan!',
            'data' => $locations
        ], 201);
    }
}
