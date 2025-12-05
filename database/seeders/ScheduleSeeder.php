<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;

class ScheduleSeeder extends Seeder
{
    public function run()
    {
        // pastikan subject_id, class_id, teacher_id sesuai data yang ada
        Schedule::insert([
            [
                'class_id' => 1,
                'subject_id' => 1,
                'teacher_id' => 1,
                'hari' => 'Senin',
                'jam_mulai' => '07:30:00',
                'jam_selesai' => '09:00:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'class_id' => 1,
                'subject_id' => 2,
                'teacher_id' => 2,
                'hari' => 'Selasa',
                'jam_mulai' => '09:15:00',
                'jam_selesai' => '10:45:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
