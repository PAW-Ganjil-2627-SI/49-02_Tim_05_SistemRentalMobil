<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakApiController extends Controller
{
    public function index()
    {
        $data = Kontak::all();

        return response()->json([
            'status' => true,
            'message' => 'Data kontak berhasil diambil',
            'data' => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string',
        ]);

        $item = Kontak::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data kontak berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    public function show($id)
    {
        $item = Kontak::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data kontak tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail kontak berhasil diambil',
            'data' => $item
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $item = Kontak::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data kontak tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'pesan' => 'sometimes|required|string',
        ]);

        $item->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data kontak berhasil diperbarui',
            'data' => $item
        ], 200);
    }

    public function destroy($id)
    {
        $item = Kontak::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data kontak tidak ditemukan',
                'data' => null
            ], 404);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data kontak berhasil dihapus',
            'data' => null
        ], 200);
    }
}