<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        Anggota::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_telp' => '081234567890',
            'alamat' => 'Jl. Merdeka No.10, Banda Aceh',
        ]);

        Anggota::create([
            'nama' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'no_telp' => '089876543210',
            'alamat' => 'Jl. Melati No.5, Aceh Besar',
        ]);
    }
}
