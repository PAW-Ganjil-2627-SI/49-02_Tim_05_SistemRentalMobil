<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use Illuminate\Http\Request;

class PaketApiController extends Controller
{
    public function index()
    {
        $pakets = Paket::all();

        return response()->json([
            'status' => true,
            'message' => 'Data paket berhasil diambil',
            'data' => $pakets
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'nullable|string|max:100',
        ]);

        $paket = Paket::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data paket berhasil ditambahkan',
            'data' => $paket
        ], 201);
    }

    public function show($id)
    {
        $paket = Paket::find($id);

        if (!$paket) {
            return response()->json([
                'status' => false,
                'message' => 'Data paket tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail data paket berhasil diambil',
            'data' => $paket
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $paket = Paket::find($id);

        if (!$paket) {
            return response()->json([
                'status' => false,
                'message' => 'Data paket tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'nama_paket' => 'sometimes|required|string|max:255',
            'deskripsi' => 'sometimes|nullable|string',
            'harga' => 'sometimes|required|numeric|min:0',
            'durasi' => 'sometimes|nullable|string|max:100',
        ]);

        $paket->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data paket berhasil diperbarui',
            'data' => $paket
        ], 200);
    }

    public function destroy($id)
    {
        $paket = Paket::find($id);

        if (!$paket) {
            return response()->json([
                'status' => false,
                'message' => 'Data paket tidak ditemukan',
                'data' => null
            ], 404);
        }

        $paket->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data paket berhasil dihapus',
            'data' => null
        ], 200);
    }
}