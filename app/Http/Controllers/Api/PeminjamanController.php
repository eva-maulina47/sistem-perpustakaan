<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])->get();
        return response()->json($peminjaman);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'buku_id' => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date',
            'status' => 'nullable|in:dipinjam,dikembalikan',
        ]);

        // Default logika tanggal_kembali
        if (!isset($data['status']) || $data['status'] === 'dipinjam') {
            $data['status'] = 'dipinjam';
            $data['tanggal_kembali'] = null;
        } elseif ($data['status'] === 'dikembalikan' && empty($data['tanggal_kembali'])) {
            $data['tanggal_kembali'] = now()->format('Y-m-d');
        }

        $peminjaman = Peminjaman::create($data);
        return response()->json($peminjaman->load(['anggota', 'buku']), 201);
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])->findOrFail($id);
        return response()->json($peminjaman);
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $data = $request->validate([
            'tanggal_kembali' => 'nullable|date',
            'status' => 'nullable|in:dipinjam,dikembalikan',
        ]);

        // Logika untuk konsistensi tanggal_kembali
        if (isset($data['status']) && $data['status'] === 'dipinjam') {
            $data['tanggal_kembali'] = null;
        } elseif (isset($data['status']) && $data['status'] === 'dikembalikan' && empty($data['tanggal_kembali'])) {
            $data['tanggal_kembali'] = now()->format('Y-m-d');
        }

        $peminjaman->update($data);
        return response()->json($peminjaman->load(['anggota', 'buku']));
    }

    public function destroy($id)
    {
        Peminjaman::destroy($id);
        return response()->json(['message' => 'Peminjaman berhasil dihapus']);
    }
}
