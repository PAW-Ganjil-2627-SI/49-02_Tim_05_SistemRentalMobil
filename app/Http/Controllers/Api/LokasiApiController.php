<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiApiController extends Controller
{
    public function index()
    {
        $data = Lokasi::all();

        return response()->json([
            'status' => true,
            'message' => 'Data lokasi berhasil diambil',
            'data' => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jam_operasional' => 'nullable|string|max:100',
        ]);

        $item = Lokasi::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data lokasi berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    public function show($id)
    {
        $item = Lokasi::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data lokasi tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail lokasi berhasil diambil',
            'data' => $item
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $item = Lokasi::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data lokasi tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'nama_lokasi' => 'sometimes|required|string|max:255',
            'alamat' => 'sometimes|required|string',
            'jam_operasional' => 'sometimes|nullable|string|max:100',
        ]);

        $item->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data lokasi berhasil diperbarui',
            'data' => $item
        ], 200);
    }

    public function destroy($id)
    {
        $item = Lokasi::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data lokasi tidak ditemukan',
                'data' => null
            ], 404);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data lokasi berhasil dihapus',
            'data' => null
        ], 200);
    }
}