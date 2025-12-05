<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Extracurricular;

class ExtracurricularSeeder extends Seeder
{
    public function run()
    {
        Extracurricular::insert([
            ['nama_ekskul' => 'Pramuka', 'pembina' => 'Guru Satu', 'hari' => 'Rabu', 'jam' => '15:00:00', 'created_at'=>now(), 'updated_at'=>now()],
            ['nama_ekskul' => 'Futsal', 'pembina' => 'Guru Dua', 'hari' => 'Kamis', 'jam' => '16:00:00', 'created_at'=>now(), 'updated_at'=>now()],
        ]);
    }
}
