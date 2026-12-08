<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Armada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ArmadaApiController extends Controller
{
    public function index()
    {
        $armada = Armada::all();

        return response()->json([
            'status'  => true,
            'message' => 'Data armada berhasil diambil',
            'data'    => $armada
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plat_nomor' => 'required|string|unique:tabel_armada,plat_nomor',
            'merk'       => 'required|string',
            'tahun'      => 'required|numeric',
            'transmisi'  => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $armada = Armada::create($validator->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Data armada berhasil ditambahkan',
            'data'    => $armada
        ], 201);
    }

    public function show($plat_nomor)
    {
        $armada = Armada::find($plat_nomor);

        if (!$armada) {
            return response()->json([
                'status'  => false,
                'message' => 'Data armada tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Detail armada ditemukan',
            'data'    => $armada
        ], 200);
    }

    public function update(Request $request, $plat_nomor)
    {
        $armada = Armada::find($plat_nomor);

        if (!$armada) {
            return response()->json([
                'status'  => false,
                'message' => 'Data armada tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'plat_nomor' => 'sometimes|required|string|unique:tabel_armada,plat_nomor,' . $plat_nomor . ',plat_nomor',
            'merk'       => 'sometimes|required|string',
            'tahun'      => 'sometimes|required|numeric',
            'transmisi'  => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $armada->update($validator->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Data armada berhasil diperbarui',
            'data'    => $armada
        ], 200);
    }

    public function destroy($plat_nomor)
    {
        $armada = Armada::find($plat_nomor);

        if (!$armada) {
            return response()->json([
                'status'  => false,
                'message' => 'Data armada tidak ditemukan'
            ], 404);
        }

        $armada->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data armada berhasil dihapus'
        ], 200);
    }
}