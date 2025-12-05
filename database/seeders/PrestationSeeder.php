<?php

namespace Database\Seeders;

use App\Models\Prestation;
use Illuminate\Database\Seeder;

class PrestationSeeder extends Seeder
{
    public function run()
    {
        Prestation::create([
            'judul' => 'Lomba Sepak Bola',
            'isi' => 'Tim sepak bola kami memenangkan juara 1 di turnamen nasional.',
            'kategori' => 'Olahraga',
            'gambar' => null,
        ]);

        Prestation::create([
            'judul' => 'Penampilan Paduan Suara',
            'isi' => 'Paduan suara sekolah kami memenangkan medali emas di festival musik internasional.',
            'kategori' => 'Seni & Budaya',
            'gambar' => null,
        ]);
    }
}
