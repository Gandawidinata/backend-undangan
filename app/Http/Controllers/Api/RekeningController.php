<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rekening;
use Illuminate\Http\Request;

class RekeningController extends Controller
{
    public function index()
    {
        return response()->json(Rekening::all());
    }

    public function store(Request $request)
    {
        $data = Rekening::create($request->all());

        return response()->json([
            'message' => 'Rekening berhasil disimpan',
            'data' => $data
        ], 201);
    }

    public function show(string $id)
    {
        return response()->json(Rekening::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $rekening = Rekening::findOrFail($id);

        $rekening->update($request->all());

        return response()->json([
            'message' => 'Rekening berhasil diupdate',
            'data' => $rekening
        ]);
    }

    public function destroy(string $id)
    {
        Rekening::destroy($id);

        return response()->json([
            'message' => 'Rekening berhasil dihapus'
        ]);
    }
}