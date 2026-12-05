<?php

namespace App\Http\Controllers;

use App\Models\Palette;
use Illuminate\Http\Request;

class PaletteController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Palette::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_palette' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'array_warna' => 'required|array'
        ]);

        $palette = Palette::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Palette berhasil ditambahkan',
            'data' => $palette
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $palette = Palette::findOrFail($id);

        $validated = $request->validate([
            'nama_palette' => 'sometimes|required|string|max:255',
            'kategori' => 'sometimes|required|string|max:255',
            'array_warna' => 'sometimes|required|array'
        ]);

        $palette->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Palette berhasil diperbarui',
            'data' => $palette
        ]);
    }

    public function destroy($id)
    {
        $palette = Palette::findOrFail($id);

        $palette->delete();

        return response()->json([
            'success' => true,
            'message' => 'Palette berhasil dihapus'
        ]);
    }
}
