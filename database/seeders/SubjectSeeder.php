<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run()
    {
        Subject::insert([
            ['nama_mapel' => 'Matematika', 'kode_mapel' => 'MAT01', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'IPA', 'kode_mapel' => 'IPA01', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Bahasa Indonesia', 'kode_mapel' => 'BIN01', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Bahasa Inggris', 'kode_mapel' => 'ENG01', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
