<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        Peminjaman::create([
            'anggota_id' => 1,
            'buku_id' => 1,
            'tanggal_pinjam' => '2025-10-15',
            'tanggal_kembali' => '2025-10-22',
        ]);

        Peminjaman::create([
            'anggota_id' => 2,
            'buku_id' => 2,
            'tanggal_pinjam' => '2025-10-16',
            'tanggal_kembali' => '2025-10-23',
        ]);
    }
}
