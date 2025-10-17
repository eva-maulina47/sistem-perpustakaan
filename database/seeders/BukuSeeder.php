<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::create([
            'judul' => 'Belajar Laravel Dasar',
            'penulis' => 'Andi Setiawan',
            'penerbit' => 'Informatika',
            'tahun_terbit' => 2024,
            'stok' =>10,
        ]);

        Buku::create([
            'judul' => 'Pemrograman Web Lanjut',
            'penulis' => 'Rina Marlina',
            'penerbit' => 'Erlangga',
            'tahun_terbit' => 2023,
            'stok'=>5,
        ]);
    }
}
