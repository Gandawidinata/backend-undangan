<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mempelai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MempelaiController extends Controller
{
    public function index()
{
    $mempelai = Mempelai::with('rekenings')->get();

    return response()->json($mempelai);
}

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pria' => 'required',
            'nama_wanita' => 'required',
            'foto_pria' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_wanita' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_pria')) {
            $validated['foto_pria'] =
                $request->file('foto_pria')
                ->store('mempelai', 'public');
        }

        if ($request->hasFile('foto_wanita')) {
            $validated['foto_wanita'] =
                $request->file('foto_wanita')
                ->store('mempelai', 'public');
        }

        $data = Mempelai::create($validated);

        return response()->json([
            'message' => 'Mempelai berhasil disimpan',
            'data' => $data,
            'foto_pria_url' =>
                $data->foto_pria
                ? asset('storage/' . $data->foto_pria)
                : null,
            'foto_wanita_url' =>
                $data->foto_wanita
                ? asset('storage/' . $data->foto_wanita)
                : null,
        ], 201);
    }

    public function show(string $id)
    {
        $data = Mempelai::findOrFail($id);

        return response()->json([
            'data' => $data,
            'foto_pria_url' =>
                $data->foto_pria
                ? asset('storage/' . $data->foto_pria)
                : null,
            'foto_wanita_url' =>
                $data->foto_wanita
                ? asset('storage/' . $data->foto_wanita)
                : null,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $mempelai = Mempelai::findOrFail($id);

        $validated = $request->validate([
            'nama_pria' => 'sometimes|required',
            'nama_wanita' => 'sometimes|required',
            'foto_pria' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_wanita' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_pria')) {

            if ($mempelai->foto_pria) {
                Storage::disk('public')
                    ->delete(
                        $mempelai->foto_pria
                    );
            }

            $validated['foto_pria'] =
                $request->file('foto_pria')
                ->store('mempelai', 'public');
        }

        if ($request->hasFile('foto_wanita')) {

            if ($mempelai->foto_wanita) {
                Storage::disk('public')
                    ->delete(
                        $mempelai->foto_wanita
                    );
            }

            $validated['foto_wanita'] =
                $request->file('foto_wanita')
                ->store('mempelai', 'public');
        }

        $mempelai->update($validated);

        return response()->json([
            'message' => 'Mempelai berhasil diupdate',
            'data' => $mempelai
        ]);
    }

    public function destroy(string $id)
    {
        $mempelai =
            Mempelai::findOrFail($id);

        if ($mempelai->foto_pria) {
            Storage::disk('public')
                ->delete(
                    $mempelai->foto_pria
                );
        }

        if ($mempelai->foto_wanita) {
            Storage::disk('public')
                ->delete(
                    $mempelai->foto_wanita
                );
        }

        $mempelai->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);

    }

    
}