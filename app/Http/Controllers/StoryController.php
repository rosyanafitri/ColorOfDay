<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StoryController extends Controller
{
    private const COLOR_OPTIONS = [
        'Off-White Cream',
        'Classic Denim Blue',
        'Pure White',
        'Charcoal Dark Grey',
        'Soft Beige / Oatmeal',
        'Jet Black',
        'Sage Green',
        'Sand Khaki / Cream',
        'Terracotta Warm',
        'Off-White / Beige',
        'Mocha / Chocolate',
        'Soft Ivory Cream',
        'Mustard Gold',
        'Deep Navy Blue',
        'Dusty Rose / Mauve',
        'Light Grey / Off-White',
        'Sky Blue Breeze',
        'White / Light Khaki',
        'Burgundy Wine',
        'Black / Dark Denim',
        'Lilac Lavender',
        'Cloudy White',
        'Olive Green',
        'Warm Cream / Off-White',
    ];

    /**
     * Mengambil seluruh riwayat cerita.
     */
    public function index(): JsonResponse
    {
        try {
            $stories = Story::latest()->get();

            return response()->json($stories, 200);

        } catch (\Throwable $exception) {

            \Log::error('Gagal mengambil riwayat cerita', [
                'error' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil riwayat cerita.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    /**
     * Menyimpan cerita baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_cerita' => ['nullable', 'string', 'max:100'],
            'isi_cerita' => ['required', 'string', 'max:500'],
            'rekomendasi_warna' => ['nullable', 'array'],
            'rekomendasi_warna.*' => [
                'string',
                'in:' . implode(',', self::COLOR_OPTIONS),
            ],
        ], [
            'judul_cerita.max' => 'Judul cerita maksimal 100 karakter.',
            'isi_cerita.required' => 'Cerita wajib diisi.',
            'isi_cerita.max' => 'Cerita maksimal 500 karakter.',
        ]);

        try {
            $storyText = trim($validated['isi_cerita']);

            $colors = array_values(array_unique(
                $validated['rekomendasi_warna'] ?? []
            ));

            if (count($colors) < 2) {
                $colors = $this->getSuggestedColors($storyText);
            }

            $title = trim($validated['judul_cerita'] ?? '');

            if ($title === '') {
                $title = $this->getSuggestedTitle($storyText);
            }

            $story = Story::create([
                'judul_cerita' => $title,
                'isi_cerita' => $storyText,
                'rekomendasi_warna' => $colors,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cerita berhasil disimpan ke riwayat.',
                    'data' => $story,
                ], 201);
            }

            return redirect('/#riwayat')
                ->with('success', 'Cerita berhasil disimpan.');

        } catch (\Throwable $exception) {

            \Log::error('Gagal menyimpan cerita', [
                'error' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Cerita gagal disimpan.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    /**
     * Menentukan rekomendasi warna berdasarkan cerita.
     */
    private function getSuggestedColors(string $story): array
    {
        $story = mb_strtolower($story, 'UTF-8');

        if (
            str_contains($story, 'hujan') ||
            str_contains($story, 'dingin') ||
            str_contains($story, 'mendung')
        ) {
            return ['Soft Beige / Oatmeal', 'Classic Denim Blue'];
        }

        if (
            str_contains($story, 'rapat') ||
            str_contains($story, 'kerja') ||
            str_contains($story, 'presentasi') ||
            str_contains($story, 'skripsi')
        ) {
            return ['Pure White', 'Charcoal Dark Grey'];
        }

        if (
            str_contains($story, 'jalan') ||
            str_contains($story, 'nongkrong') ||
            str_contains($story, 'cafe') ||
            str_contains($story, 'hangout')
        ) {
            return ['Sky Blue Breeze', 'White / Light Khaki'];
        }

        if (
            str_contains($story, 'galau') ||
            str_contains($story, 'capek') ||
            str_contains($story, 'sedih') ||
            str_contains($story, 'pusing')
        ) {
            return ['Dusty Rose / Mauve', 'Light Grey / Off-White'];
        }

        if (
            str_contains($story, 'panas') ||
            str_contains($story, 'pantai') ||
            str_contains($story, 'cerah')
        ) {
            return ['Sage Green', 'Sand Khaki / Cream'];
        }

        return ['Off-White Cream', 'Classic Denim Blue'];
    }

    /**
     * Membuat judul cerita otomatis.
     */
    private function getSuggestedTitle(string $story): string
    {
        $story = mb_strtolower($story, 'UTF-8');

        if (
            str_contains($story, 'rapat') ||
            str_contains($story, 'kerja') ||
            str_contains($story, 'presentasi') ||
            str_contains($story, 'skripsi')
        ) {
            return 'Professional & Confident';
        }

        if (
            str_contains($story, 'hujan') ||
            str_contains($story, 'dingin') ||
            str_contains($story, 'mendung')
        ) {
            return 'Cozy & Warm Layers';
        }

        if (
            str_contains($story, 'jalan') ||
            str_contains($story, 'nongkrong') ||
            str_contains($story, 'cafe') ||
            str_contains($story, 'hangout')
        ) {
            return 'Trendy Urban Chic';
        }

        if (
            str_contains($story, 'galau') ||
            str_contains($story, 'capek') ||
            str_contains($story, 'sedih') ||
            str_contains($story, 'pusing')
        ) {
            return 'Healing Comfort Vibe';
        }

        if (
            str_contains($story, 'panas') ||
            str_contains($story, 'pantai') ||
            str_contains($story, 'cerah')
        ) {
            return 'Breezy Summer Refresh';
        }

        return 'Effortless Daily Look';
    }
}
