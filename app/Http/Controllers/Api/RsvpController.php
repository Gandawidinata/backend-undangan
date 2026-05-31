<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rsvp;
use Illuminate\Http\Request;

class RsvpController extends Controller
{
    public function index()
    {
        return response()->json(
            Rsvp::with('tamu')->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tamu_id' => 'required',
            'kehadiran' => 'required',
            'jumlah_orang' => 'required|integer'
        ]);

        $data = Rsvp::create($validated);

        return response()->json([
            'message' => 'RSVP berhasil disimpan',
            'data' => $data
        ], 201);
    }

    public function show(string $id)
    {
        return response()->json(Rsvp::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $rsvp = Rsvp::findOrFail($id);

        $rsvp->update($request->all());

        return response()->json([
            'message' => 'RSVP berhasil diupdate',
            'data' => $rsvp
        ]);
    }

    public function destroy(string $id)
    {
        Rsvp::destroy($id);

        return response()->json([
            'message' => 'RSVP berhasil dihapus'
        ]);
    }
}