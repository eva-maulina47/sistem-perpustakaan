<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    public function index()
    {
        return response()->json(Anggota::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:anggota,email',
            'no_telp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
        ]);

        $anggota = Anggota::create($data);
        return response()->json($anggota, 201);
    }

    public function show($id)
    {
        $anggota = Anggota::findOrFail($id);
        return response()->json($anggota);
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $data = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:anggota,email,' . $id,
            'no_telp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
        ]);

        $anggota->update($data);
        return response()->json($anggota);
    }

    public function destroy($id)
    {
        Anggota::destroy($id);
        return response()->json(['message' => 'Anggota berhasil dihapus']);
    }
}
