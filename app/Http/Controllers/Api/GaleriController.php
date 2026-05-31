<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        return response()->json(
            Galeri::all()->map(function ($item) {

                $item->gambar_url =
                    asset(
                        'storage/' .
                        $item->gambar
                    );

                return $item;
            })
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' =>
                'required|image|mimes:jpg,jpeg,png|max:4096'
        ]);

        $validated['gambar'] =
            $request->file('gambar')
            ->store('galeri', 'public');

        $data =
            Galeri::create($validated);

        return response()->json([
            'message' =>
                'Galeri berhasil ditambahkan',
            'data' => $data,
            'gambar_url' =>
                asset(
                    'storage/' .
                    $data->gambar
                )
        ], 201);
    }

    public function destroy(string $id)
    {
        $galeri =
            Galeri::findOrFail($id);

        if ($galeri->gambar) {
            Storage::disk('public')
                ->delete(
                    $galeri->gambar
                );
        }

        $galeri->delete();

        return response()->json([
            'message' =>
                'Galeri berhasil dihapus'
        ]);
    }
}