<?php

namespace App\Http\Controllers;

use App\Models\Palette;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaletteController extends Controller
{
    // Mengambil semua data palette
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Palette::all()
        ]);
    }

    // Mengambil satu data palette
    public function show($id)
    {
        $palette = Palette::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $palette
        ]);
    }

    // Menambahkan palette sekaligus upload gambar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_palette' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'array_warna' => 'required|array',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('palettes', 'public');
        }

        $palette = Palette::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Palette berhasil ditambahkan',
            'data' => $palette
        ], 201);
    }

    // Mengubah data palette dan gambar
    public function update(Request $request, $id)
    {
        $palette = Palette::findOrFail($id);

        $validated = $request->validate([
            'nama_palette' => 'sometimes|required|string|max:255',
            'kategori' => 'sometimes|required|string|max:255',
            'array_warna' => 'sometimes|required|array',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {

            // Menghapus gambar lama
            if ($palette->image) {
                Storage::disk('public')->delete($palette->image);
            }

            // Menyimpan gambar baru
            $validated['image'] = $request->file('image')
                ->store('palettes', 'public');
        }

        $palette->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Palette berhasil diperbarui',
            'data' => $palette
        ]);
    }

    // Menghapus palette
    public function destroy($id)
    {
        $palette = Palette::findOrFail($id);

        // Menghapus gambar dari storage
        if ($palette->image) {
            Storage::disk('public')->delete($palette->image);
        }

        $palette->delete();

        return response()->json([
            'success' => true,
            'message' => 'Palette berhasil dihapus'
        ]);
    }
}
