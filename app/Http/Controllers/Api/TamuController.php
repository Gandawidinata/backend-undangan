<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TamuController extends Controller
{
    public function index()
    {
        return response()->json(Tamu::all());
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'nama_tamu' => 'required|string|max:255',
    ]);

    $baseSlug = Str::slug($validated['nama_tamu']);

    // CEK DUPLIKAT SLUG
    $slug = $baseSlug;
    $count = 1;

    while (Tamu::where('slug', $slug)->exists()) {
        $slug = $baseSlug . '-' . $count;
        $count++;
    }

    $validated['slug'] = $slug;
    $validated['status'] = 'aktif';

    $data = Tamu::create($validated);

    return response()->json([
        'message' => 'Tamu berhasil ditambahkan',
        'data' => $data
    ], 201);
}

   public function showBySlug($slug)
{
    $tamu = Tamu::where('slug', $slug)->first();

    if (!$tamu) {
        return response()->json([
            'message' => 'Tamu tidak ditemukan'
        ], 404);
    }

    return response()->json($tamu);
}

    public function show(string $id)
    {
        return response()->json(Tamu::findOrFail($id));
    }

   public function update(Request $request, string $id)
{
    $tamu = Tamu::findOrFail($id);

    $validated = $request->validate([
        'nama_tamu' => 'sometimes|string|max:255',
        'status' => 'sometimes|string',
    ]);

    $tamu->update($validated);

    return response()->json([
        'message' => 'Tamu berhasil diupdate',
        'data' => $tamu
    ]);

    }

    public function destroy(string $id)
    {
        Tamu::destroy($id);

        return response()->json([
            'message' => 'Tamu berhasil dihapus'
        ]);
    }
}