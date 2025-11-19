<?php

namespace App\Http\Controllers;

use App\Models\Books;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BooksController extends Controller
{
    /**
     * 📋 Menampilkan daftar Bookings (dengan filter dan pagination)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Books::with(['kos', 'user'])->orderByDesc('id');

        if ($request->filled('kos_id')) {
            $query->where('kos_id', $request->input('kos_id'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('status')) {
            $status = strtolower($request->input('status'));
            if (in_array($status, ['pending', 'accept', 'reject'])) {
                $query->where('status', $status);
            }
        }

        if ($request->filled('month')) {
            $query->whereMonth('start_date', $request->input('month'));
        }

        if ($request->filled('year')) {
            $query->whereYear('start_date', $request->input('year'));
        }

        $perPage = (int) $request->input('per_page', 10);
        $Bookss = $query->paginate($perPage)->appends($request->query());

        return response()->json([
            'status' => true,
            'message' => 'Daftar Booking berhasil diambil',
            'data' => $Bookss
        ]);
    }

    /**
     * ➕ Tambah booking baru
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kos_id' => ['required', 'exists:kos,id'],
            'user_id' => ['required', 'exists:users,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['nullable', 'in:pending,accept,reject'],
        ]);

        $data['status'] = $data['status'] ?? 'pending';

        $Books = Books::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Booking berhasil dibuat',
            'data' => $Books
        ], 201);
    }

    /**
     * 🔍 Detail booking
     */
    public function show($id): JsonResponse
    {
        $Books = Books::with(['user', 'kos'])->find($id);

        if (!$Books) {
            return response()->json([
                'status' => false,
                'message' => 'Booking tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail booking ditemukan',
            'data' => $Books
        ]);
    }

    /**
     * ✏️ Update booking
     */
    public function update(Request $request, $id): JsonResponse
    {
        $Books = Books::find($id);
        if (!$Books) {
            return response()->json([
                'status' => false,
                'message' => 'Booking tidak ditemukan'
            ], 404);
        }

        $data = $request->validate([
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', 'after_or_equal:start_date'],
            'status' => ['sometimes', 'in:pending,accept,reject'],
        ]);

        $Books->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Booking berhasil diperbarui',
            'data' => $Books
        ]);
    }

    /**
     * 🗑️ Hapus booking
     */
    public function destroy($id): JsonResponse
    {
        $Books = Books::find($id);
        if (!$Books) {
            return response()->json([
                'status' => false,
                'message' => 'Booking tidak ditemukan'
            ], 404);
        }

        $Books->delete();

        return response()->json([
            'status' => true,
            'message' => 'Booking berhasil dihapus'
        ]);
    }

    /**
     * 🔄 Update status booking (khusus owner)
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,accept,reject'
        ]);

        $Books = Books::find($id);
        if (!$Books) {
            return response()->json([
                'status' => false,
                'message' => 'Booking tidak ditemukan'
            ], 404);
        }

        $Books->update(['status' => $request->status]);

        return response()->json([
            'status' => true,
            'message' => 'Status booking diperbarui menjadi: ' . $request->status,
            'data' => $Books
        ]);
    }

    /**
     * 📜 Histori booking untuk owner (filter: bulan, tahun, atau tanggal)
     */
    public function ownerHistory(Request $request, $ownerId): JsonResponse
    {
        $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year'  => 'nullable|integer|min:2000|max:2100',
            'date'  => 'nullable|date',
        ]);

        $query = Books::with(['user', 'kos'])
            ->whereHas('kos', function ($q) use ($ownerId) {
                $q->where('user_id', $ownerId);  // Hanya booking pada kos milik owner
            })
            ->orderByDesc('start_date');

        if ($request->filled('month')) {
            $query->whereMonth('start_date', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('start_date', $request->year);
        }

        if ($request->filled('date')) {
            $query->whereDate('start_date', $request->date);
        }

        $history = $query->get();

        return response()->json([
            'status' => true,
            'message' => 'Histori booking berhasil diambil',
            'data' => $history
        ]);
    }
}
