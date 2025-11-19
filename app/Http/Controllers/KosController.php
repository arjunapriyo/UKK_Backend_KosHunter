<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KosController extends Controller
{
    /**
     * 📋 Tampilkan semua kos
     */
    public function index(Request $request)
    {
        // Query dasar
        $query = Kos::query();

        // Jika request punya parameter gender (contoh: ?gender=male)
        if ($request->has('gender')) {
            $gender = $request->gender;

            // Validasi nilai gender
            if (!in_array($gender, ['male', 'female', 'all'])) {
                return response()->json([
                    'status' => false,
                    'message' => 'Parameter gender tidak valid. Gunakan: male, female, atau all.'
                ], 400);
            }

            // Filter berdasarkan gender
            $query->where('gender', $gender);
        }

        // Ambil data hasil query
        $data = $query->get();

        return response()->json([
            'status' => true,
            'message' => $request->has('gender')
                ? 'Daftar kos berdasarkan gender: ' . $request->gender
                : 'Daftar semua kos berhasil diambil.',
            'data' => $data
        ]);
    }

    /**
     * 🔍 Tampilkan detail kos berdasarkan ID
     */
    public function show($id)
    {
        $kos = Kos::find($id);

        if (!$kos) {
            return response()->json([
                'status' => false,
                'message' => 'Kos tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Data kos berhasil ditemukan',
            'data' => $kos
        ]);
    }

    /**
     * ➕ Tambah kos baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'price_per_month' => 'required|numeric',
            'gender' => 'required|in:male,female,all',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $kos = Kos::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'address' => $request->address,
            'price_per_month' => $request->price_per_month,
            'gender' => $request->gender,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Kos berhasil ditambahkan!',
            'data' => $kos
        ], 201);
    }

    /**
     * ✏️ Update kos berdasarkan ID
     */
    public function update(Request $request, $id)
    {
        $kos = Kos::find($id);

        if (!$kos) {
            return response()->json([
                'status' => false,
                'message' => 'Kos tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'price_per_month' => 'required|numeric',
            'gender' => 'required|in:male,female,all',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $kos->update([
            'name' => $request->name,
            'address' => $request->address,
            'price_per_month' => $request->price_per_month,
            'gender' => $request->gender,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Kos berhasil diperbarui!',
            'data' => $kos
        ]);
    }

    /**
     * 🗑️ Hapus kos berdasarkan ID
     */
    public function destroy($id)
    {
        $kos = Kos::find($id);

        if (!$kos) {
            return response()->json([
                'status' => false,
                'message' => 'Kos tidak ditemukan'
            ], 404);
        }

        $kos->delete();

        return response()->json([
            'status' => true,
            'message' => 'Kos berhasil dihapus'
        ]);
    }
}
