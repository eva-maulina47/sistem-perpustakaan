<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    public function index()
    {
        return response()->json(Buku::all());
    }

    public function store(Request $request)
    {
    $validatedData = $request->validate([
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'stok' => 'nullable|integer'
    ]);

    $validatedData['stok'] = $validatedData['stok'] ?? 0; // tambahkan default 0

    $buku = Buku::create($validatedData);
    return response()->json($buku);
}


    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->update($request->validate([
            'judul' => 'sometimes|string|max:255',
            'penulis' => 'sometimes|string|max:255',
            'penerbit' => 'sometimes|string|max:255',
            'tahun_terbit' => 'sometimes|integer',
            'stok' => 'sometimes|integer|min:0',
        ]));
        return response()->json($buku);
    }

    public function destroy($id)
    {
        Buku::destroy($id);
        return response()->json(['message' => 'Buku berhasil dihapus']);
    }
}
