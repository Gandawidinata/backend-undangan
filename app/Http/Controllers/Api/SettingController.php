<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return response()->json(Setting::all());
    }

    public function store(Request $request)
    {
        $data = Setting::create($request->all());

        return response()->json([
            'message' => 'Setting berhasil disimpan',
            'data' => $data
        ], 201);
    }

    public function show(string $id)
    {
        return response()->json(Setting::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $setting = Setting::findOrFail($id);

        $setting->update($request->all());

        return response()->json([
            'message' => 'Setting berhasil diupdate',
            'data' => $setting
        ]);
    }

    public function destroy(string $id)
    {
        Setting::destroy($id);

        return response()->json([
            'message' => 'Setting berhasil dihapus'
        ]);
    }
}