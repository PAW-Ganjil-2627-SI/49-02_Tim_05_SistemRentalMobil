<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use Illuminate\Http\Request;

class JenisLayananApiController extends Controller
{
    public function index()
    {
        $data = JenisLayanan::all();

        return response()->json([
            'status' => true,
            'message' => 'Data jenis layanan berhasil diambil',
            'data' => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'nullable|numeric|min:0',
        ]);

        $item = JenisLayanan::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data jenis layanan berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    public function show($id)
    {
        $item = JenisLayanan::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data jenis layanan tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail jenis layanan berhasil diambil',
            'data' => $item
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $item = JenisLayanan::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data jenis layanan tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'nama_layanan' => 'sometimes|required|string|max:255',
            'deskripsi' => 'sometimes|nullable|string',
            'harga' => 'sometimes|nullable|numeric|min:0',
        ]);

        $item->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data jenis layanan berhasil diperbarui',
            'data' => $item
        ], 200);
    }

    public function destroy($id)
    {
        $item = JenisLayanan::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data jenis layanan tidak ditemukan',
                'data' => null
            ], 404);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data jenis layanan berhasil dihapus',
            'data' => null
        ], 200);
    }
}