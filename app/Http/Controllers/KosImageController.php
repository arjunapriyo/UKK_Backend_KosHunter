<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KosImage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;


class KosImageController extends Controller
{
    // Menampilkan semua gambar untuk satu kos
    public function index($kosId)
    {
        $images = KosImage::where('kos_id', $kosId)->get();

        return response()->json([
            'status' => true,
            'images' => $images
        ]);
    }

    // Menyimpan gambar baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kos_id' => 'required|exists:kos,id',
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/kos_images'), $filename);

        $filepath = 'uploads/kos_images/' . $filename;

        $image = KosImage::create([
            'kos_id' => $request->kos_id,
            'file' => $filepath,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Gambar berhasil diunggah',
            'data' => $image
        ], 201);
    }

    // Menghapus gambar
    public function destroy($id)
    {
        $image = KosImage::findOrFail($id);

        // hapus file fisik
        if (Storage::disk('public')->exists(str_replace('storage/', '', $image->file))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $image->file));
        }

        $image->delete();

        return response()->json(['message' => 'Foto berhasil dihapus']);
    }
}
