<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ppdb;

class PpdbSeeder extends Seeder
{
    public function run()
    {
        // menggunakan factory
        // Ppdb::factory()->count(8)->create();

        // atau contoh manual:
        Ppdb::insert([
          ['nama_lengkap'=>'Calon Satu','asal_sekolah'=>'SD Negeri 1','status'=>'pending','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
