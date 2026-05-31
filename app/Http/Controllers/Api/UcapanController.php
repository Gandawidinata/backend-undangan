<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Events\UcapanCreated;
use App\Models\Ucapan;
use Illuminate\Http\Request;

class UcapanController extends Controller
{
    public function index()
    {
        return response()->json(
            Ucapan::latest()->get()
        );
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required',
        'pesan' => 'required',
    ]);

    $ucapan = Ucapan::create($validated);

    broadcast(
        new UcapanCreated($ucapan)
    )->toOthers();

    return response()->json($ucapan);
}

    public function show(string $id)
    {
        return response()->json(Ucapan::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $ucapan = Ucapan::findOrFail($id);

        $ucapan->update($request->all());

        return response()->json([
            'message' => 'Ucapan berhasil diupdate',
            'data' => $ucapan
        ]);
    }

    public function destroy(string $id)
    {
        Ucapan::destroy($id);

        return response()->json([
            'message' => 'Ucapan berhasil dihapus'
        ]);
    }


    
}