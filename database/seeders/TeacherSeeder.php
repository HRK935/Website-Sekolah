<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run()
    {
        // ambil id role Guru (seharusnya sudah dibuat oleh RoleSeeder)
        $guruRoleId = Role::where('name', 'Guru')->value('id');

        // buat user + teacher 1
        $u1 = User::create([
            'username' => 'guru1',
            'password' => Hash::make('password'),
            'role_id' => $guruRoleId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Teacher::create([
            'user_id' => $u1->id,
            'nama_lengkap' => 'Guru Satu',
            'nip' => '1987001',
            'mapel_utama' => 'Matematika',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // buat user + teacher 2
        $u2 = User::create([
            'username' => 'guru2',
            'password' => Hash::make('password'),
            'role_id' => $guruRoleId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Teacher::create([
            'user_id' => $u2->id,
            'nama_lengkap' => 'Guru Dua',
            'nip' => '1987002',
            'mapel_utama' => 'IPA',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
