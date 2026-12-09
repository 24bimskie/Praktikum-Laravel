<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class PerpustakaanSeeder extends Seeder
{
    public function run(): void
    {
        $ani   = Anggota::create(['nama' => 'Ani']);
        $budi  = Anggota::create(['nama' => 'Budi']);
        $citra = Anggota::create(['nama' => 'Citra']);

        $web = Buku::create([
            'kode_buku'  => 'PRP-001',
            'judul_buku' => 'Pemrograman Web',
            'kategori'   => 'Teknologi',
        ]);
        $basisData = Buku::create([
            'kode_buku'  => 'PRP-002',
            'judul_buku' => 'Basis Data',
            'kategori'   => 'Teknologi',
        ]);

        Peminjaman::create(['anggota_id' => $ani->id,  'buku_id' => $web->id,       'tanggal_pinjam' => '2026-12-01']);
        Peminjaman::create(['anggota_id' => $ani->id,  'buku_id' => $basisData->id, 'tanggal_pinjam' => '2026-12-02']);
        Peminjaman::create(['anggota_id' => $budi->id, 'buku_id' => $basisData->id, 'tanggal_pinjam' => '2026-12-03']);
    }
}