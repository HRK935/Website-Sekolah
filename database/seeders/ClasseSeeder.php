<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Classe;

class ClasseSeeder extends Seeder
{
    public function run()
    {
        Classe::insert([
            ['nama_kelas' => 'X-1', 'tingkat' => 'X', 'jurusan' => 'IPA', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'X-2', 'tingkat' => 'X', 'jurusan' => 'IPS', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'XI-1', 'tingkat' => 'XI', 'jurusan' => 'IPA', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'XII-1', 'tingkat' => 'XII', 'jurusan' => 'IPA', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
