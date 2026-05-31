<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use Illuminate\Http\Request;

class AcaraController extends Controller
{
    public function index()
    {
        return response()->json(Acara::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required',
            'tanggal' => 'required',
            'jam' => 'required',
            'lokasi' => 'required',
            'alamat' => 'required'
        ]);

        $data = Acara::create($validated);

        return response()->json([
            'message' => 'Acara berhasil disimpan',
            'data' => $data
        ], 201);
    }

    public function show(string $id)
    {
        return response()->json(Acara::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $acara = Acara::findOrFail($id);

        $acara->update($request->all());

        return response()->json([
            'message' => 'Acara berhasil diupdate',
            'data' => $acara
        ]);
    }

    public function destroy(string $id)
    {
        Acara::destroy($id);

        return response()->json([
            'message' => 'Acara berhasil dihapus'
        ]);
    }
}