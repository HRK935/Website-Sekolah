<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // panggil seeder dalam urutan yang benar (roles dulu)
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            SubjectSeeder::class,
            ClasseSeeder::class,
            TeacherSeeder::class,
            StaffSeeder::class,
            StudentSeeder::class,
            ExtracurricularSeeder::class,
            AnnouncementSeeder::class,
            PpdbSeeder::class,
            ScheduleSeeder::class,
        ]);
    }
}
