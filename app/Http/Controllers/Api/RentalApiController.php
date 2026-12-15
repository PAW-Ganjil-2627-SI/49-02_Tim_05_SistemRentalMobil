<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;

class RentalApiController extends Controller
{
    public function index()
    {
        $rentals = Rental::all();

        return response()->json([
            'status' => true,
            'message' => 'Data rental berhasil diambil',
            'data' => $rentals
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'plat_nomor' => 'required|string|max:20',
            'tanggal_sewa' => 'required|date',
            'lama_sewa' => 'required|integer|min:1',
            'total_harga' => 'required|numeric|min:0',
            'status' => 'nullable|string|max:50',
        ]);

        $rental = Rental::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data rental berhasil ditambahkan',
            'data' => $rental
        ], 201);
    }

    public function show($id)
    {
        $rental = Rental::find($id);

        if (!$rental) {
            return response()->json([
                'status' => false,
                'message' => 'Data rental tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail data rental berhasil diambil',
            'data' => $rental
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $rental = Rental::find($id);

        if (!$rental) {
            return response()->json([
                'status' => false,
                'message' => 'Data rental tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'nama_penyewa' => 'sometimes|required|string|max:255',
            'plat_nomor' => 'sometimes|required|string|max:20',
            'tanggal_sewa' => 'sometimes|required|date',
            'lama_sewa' => 'sometimes|required|integer|min:1',
            'total_harga' => 'sometimes|required|numeric|min:0',
            'status' => 'sometimes|nullable|string|max:50',
        ]);

        $rental->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data rental berhasil diperbarui',
            'data' => $rental
        ], 200);
    }

    public function destroy($id)
    {
        $rental = Rental::find($id);

        if (!$rental) {
            return response()->json([
                'status' => false,
                'message' => 'Data rental tidak ditemukan',
                'data' => null
            ], 404);
        }

        $rental->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data rental berhasil dihapus',
            'data' => null
        ], 200);
    }
}