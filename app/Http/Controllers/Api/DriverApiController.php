<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverApiController extends Controller
{
    public function index()
    {
        $drivers = Driver::all();

        return response()->json([
            'status' => true,
            'message' => 'Data driver berhasil diambil',
            'data' => $drivers
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_driver' => 'required|string|max:255',
            'no_sim' => 'required|string|max:50',
            'no_telepon' => 'required|string|max:20',
            'status' => 'nullable|string|max:50',
        ]);

        $driver = Driver::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data driver berhasil ditambahkan',
            'data' => $driver
        ], 201);
    }

    public function show($id)
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return response()->json([
                'status' => false,
                'message' => 'Data driver tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail data driver berhasil diambil',
            'data' => $driver
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return response()->json([
                'status' => false,
                'message' => 'Data driver tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'nama_driver' => 'sometimes|required|string|max:255',
            'no_sim' => 'sometimes|required|string|max:50',
            'no_telepon' => 'sometimes|required|string|max:20',
            'status' => 'sometimes|nullable|string|max:50',
        ]);

        $driver->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data driver berhasil diperbarui',
            'data' => $driver
        ], 200);
    }

    public function destroy($id)
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return response()->json([
                'status' => false,
                'message' => 'Data driver tidak ditemukan',
                'data' => null
            ], 404);
        }

        $driver->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data driver berhasil dihapus',
            'data' => null
        ], 200);
    }
}