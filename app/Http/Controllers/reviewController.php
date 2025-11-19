<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    // Menampilkan semua review
    public function index()
    {
        $reviews = Review::with(['user', 'kos'])->get();
        return response()->json([
            'status' => true,
            'message' => 'Daftar semua review',
            'data' => $reviews
        ]);
    }

    // Menampilkan satu review
    public function show($id)
    {
        $review = Review::with(['user', 'kos'])->find($id);

        if (!$review) {
            return response()->json([
                'status' => false,
                'message' => 'Review tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $review
        ]);
    }

    // Membuat review baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'kos_id' => 'required|exists:kos,id',
            'comment' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $review = Review::create($validator->validated());

        return response()->json([
            'status' => true,
            'message' => 'Review berhasil dibuat',
            'data' => $review
        ], 201);
    }

    // Update review
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $review = Review::find($id);
        if (!$review) {
            return response()->json([
                'status' => false,
                'message' => 'Review tidak ditemukan'
            ], 404);
        }

        $review->update($validator->validated());

        return response()->json([
            'status' => true,
            'message' => 'Review berhasil diupdate',
            'data' => $review
        ]);
    }

    // Hapus review
    public function destroy($id)
    {
        $review = Review::find($id);

        if (!$review) {
            return response()->json([
                'status' => false,
                'message' => 'Review tidak ditemukan'
            ], 404);
        }

        $review->delete();

        return response()->json([
            'status' => true,
            'message' => 'Review berhasil dihapus'
        ]);
    }

    // Semua review oleh user tertentu
    public function reviewsByUser($userId)
    {
        $reviews = Review::with('kos')
            ->where('user_id', $userId)
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar review oleh user',
            'data' => $reviews
        ]);
    }

    // Semua review untuk kos tertentu
    public function reviewsForKos($kosId)
    {
        $reviews = Review::with('user')
            ->where('kos_id', $kosId)
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar review untuk kos',
            'data' => $reviews
        ]);
    }

    // Review terbaru untuk kos
    public function latestReview($kosId)
    {
        $review = Review::with('user')
            ->where('kos_id', $kosId)
            ->latest()
            ->first();

        return response()->json([
            'status' => true,
            'message' => 'Review terbaru untuk kos',
            'data' => $review
        ]);
    }

    // Membalas review oleh owner
    public function reply(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'reply' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $review = Review::find($id);
        if (!$review) {
            return response()->json([
                'status' => false,
                'message' => 'Review tidak ditemukan'
            ], 404);
        }

        // Update kolom reply
        $review->update(['reply' => $request->reply]);

        return response()->json([
            'status' => true,
            'message' => 'Balasan review berhasil ditambahkan',
            'data' => $review
        ]);
    }
}
