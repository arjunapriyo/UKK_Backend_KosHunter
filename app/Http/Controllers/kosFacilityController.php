<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\KosFacility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KosFacilityController extends Controller
{
    // Tambah fasilitas kos
    public function store(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'kos_id' => 'required|exists:users,id',
            'facility' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $kos = KosFacility::create([
            'kos_id' => $req->kos_id,
            'facility' => $req->facility,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Fasilitas kos berhasil ditambahkan',
            'data' => $kos
        ]);
    }

    // Perbarui data kos
    public function updateFacility(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'kos_id' => 'required|exists:kos,id',
            'facility' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $facility = KosFacility::find($id);

        if (!$facility) {
            return response()->json([
                'status' => false,
                'message' => 'Fasilitas tidak ditemukan'
            ], 404);
        }

        $facility->update([
            'kos_id' => $req->kos_id,
            'facility' => $req->facility,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Fasilitas berhasil diperbarui',
            'data' => $facility
        ]);
    }

    // Hapus data kos
    public function delete($id)
    {
        $facility = KosFacility::find($id);

        if (!$facility) {
            return response()->json([
                'status' => false,
                'message' => 'Fasilitas tidak ditemukan'
            ], 404);
        }

        $facility->delete();

        return response()->json([
            'status' => true,
            'message' => 'Fasilitas berhasil dihapus'
        ]);
    }

    // Tampilkan satu kos
   public function show($id)
    {
        $facility = KosFacility::find($id);

        if (!$facility) {
            return response()->json([
                'status' => false,
                'message' => 'Kos tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Data kos berhasil ditemukan',
            'data' => $facility
        ]);
    }

    // Tampilkan semua kos
    public function showAll()
    {
        $facility = KosFacility::all();
        return response()->json($facility);
    }
}
