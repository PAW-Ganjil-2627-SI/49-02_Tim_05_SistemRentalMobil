<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MitraPerawatan;
use Illuminate\Http\Request;

class MitraPerawatanApiController extends Controller
{
    public function index()
    {
        $data = MitraPerawatan::all();

        return response()->json([
            'status' => true,
            'message' => 'Data mitra perawatan berhasil diambil',
            'data' => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mitra' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'nullable|string|max:20',
            'layanan' => 'nullable|string|max:255',
        ]);

        $item = MitraPerawatan::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data mitra perawatan berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    public function show($id)
    {
        $item = MitraPerawatan::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data mitra perawatan tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail mitra perawatan berhasil diambil',
            'data' => $item
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $item = MitraPerawatan::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data mitra perawatan tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'nama_mitra' => 'sometimes|required|string|max:255',
            'alamat' => 'sometimes|required|string',
            'no_telepon' => 'sometimes|nullable|string|max:20',
            'layanan' => 'sometimes|nullable|string|max:255',
        ]);

        $item->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data mitra perawatan berhasil diperbarui',
            'data' => $item
        ], 200);
    }

    public function destroy($id)
    {
        $item = MitraPerawatan::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data mitra perawatan tidak ditemukan',
                'data' => null
            ], 404);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data mitra perawatan berhasil dihapus',
            'data' => null
        ], 200);
    }
}