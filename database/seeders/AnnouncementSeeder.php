<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;

class AnnouncementSeeder extends Seeder
{
    public function run()
    {
        Announcement::insert([
            [
                'judul' => 'PPDB Dibuka',
                'isi' => 'PPDB dibuka mulai tanggal 1 Juli. Silakan daftar melalui form.',
                'kategori' => 'ppdb',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'judul' => 'Jadwal Ujian',
                'isi' => 'Ujian tengah semester akan dilaksanakan minggu ke-3 bulan November.',
                'kategori' => 'petunjuk_ujian',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
